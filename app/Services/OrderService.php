<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Coupon;
use App\Models\DeliveryEvent;
use App\Utils\CustomerCart;
use App\Utils\Payment\Amount;
use App\Utils\Payment\Payment;
use App\Utils\Payment\Product as PaymentProduct;
use App\Utils\Payment\UserInfo;
use App\Utils\Utils;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Get orders query based on the user's role (admin sees all, customer sees own).
     */
    public function getOrdersQueryBasedOnUserRole(?User $user): Builder
    {
        if (!$user) {
            return Order::query()->whereRaw('1 = 0');
        }

        $isAdmin = in_array($user->role, [Utils::USER_ROLE_ADMIN, Utils::USER_ROLE_SUPER_ADMIN], true);

        if ($isAdmin) {
            return Order::query();
        }

        return Order::query()->where(function (Builder $q) use ($user) {
            $q->where('user_id', $user->id);
            if (!empty($user->email)) {
                $q->orWhereHas('user', function (Builder $uq) use ($user) {
                    $uq->where('email', $user->email);
                });
            }
        });
    }

    /**
     * Search orders by order_no, reference, or customer details.
     */
    public function searchOrders(Builder $query, ?string $search): Builder
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($search) {
            $q->where('order_no', 'like', "%{$search}%")
                ->orWhere('reference', 'like', "%{$search}%")
                ->orWhere('shipping_address', 'like', "%{$search}%")
                ->orWhereHas('user', function (Builder $uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
        });
    }

    /**
     * Apply filter criteria to the orders query.
     */
    public function applyFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('status')) {
            $query->where('order_status', $request->input('status'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('order_source')) {
            $query->where('order_source', $request->input('order_source'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        return $query;
    }

    /**
     * Process / update order status (admin action).
     */
    public function processOrder(Request $request): string
    {
        try {
            $order = Order::where('reference', $request->input('reference'))->first();
            if (!$order) {
                return 'Order not found';
            }

            if ($request->filled('order_status')) {
                $order->order_status = $request->input('order_status');
            }

            if ($request->filled('payment_status')) {
                $order->payment_status = $request->input('payment_status');
            }

            if (auth()->check()) {
                $order->processed_by = auth()->id();
            }

            $order->save();

            return 'Order processed';
        } catch (Exception $e) {
            Log::error('OrderService processOrder error: ' . $e->getMessage());
            return 'Failed to process order: ' . $e->getMessage();
        }
    }

    /**
     * Create an order from customer cart items.
     */
    public function placeOrder(
        CustomerCart $customerCart,
        string $orderSource = Utils::ORDER_SOURCE_WEB,
        string $transactionType = Utils::TRANSACTION_TYPE_PURCHASE,
        ?int $userId = null,
        string $paymentMethod = Utils::PAYMENT_METHOD_ONLINE,
        ?string $deliveryMethod = null,
        ?string $paymentGateway = null
    ): ?Order {
        return DB::transaction(function () use ($customerCart, $orderSource, $transactionType, $userId, $paymentMethod, $deliveryMethod, $paymentGateway) {
            $uid = $userId ?: ($customerCart->getUserId() ?: (auth()->id() ?? 1));

            $rawItems = $customerCart->getItems();
            if (empty($rawItems)) {
                throw new Exception('Cannot place order: cart is empty.');
            }

            // Recalculate prices and reserve stock from the database. Never trust
            // totals or quantities supplied by the browser/cache.
            $products = [];
            $totalPrice = 0.0;
            foreach ($rawItems as $ref => $quantity) {
                $product = Product::where(function (Builder $query) use ($ref) {
                    $query->where('reference', $ref);
                    if (is_numeric($ref)) {
                        $query->orWhere('id', (int) $ref);
                    }
                })->lockForUpdate()->first();

                if (!$product || !$product->active) {
                    throw new Exception('One or more products are unavailable.');
                }

                $qty = max(1, (int) $quantity);
                if ($qty > $product->quantity) {
                    throw new Exception("Insufficient stock for {$product->title}.");
                }

                $products[(string) $ref] = [$product, $qty];
                $totalPrice += ((float) $product->price) * $qty;
            }

            foreach (array_unique($customerCart->getCouponsApplied()) as $code) {
                $coupon = Coupon::where('code', $code)
                    ->where('status', Utils::STATUS_ACTIVE)
                    ->lockForUpdate()
                    ->first();
                if ($coupon && $coupon->available_slots > 0) {
                    $totalPrice *= max(0, 1 - ((float) $coupon->rate / 100));
                    $coupon->decrement('available_slots');
                }
            }

            // 1. Create Transaction record
            $transaction = Transaction::create([
                'type' => $transactionType,
                'reference' => Str::uuid()->toString(),
                'description' => "Order purchase via {$orderSource}",
                'status' => Utils::STATUS_CREATED,
                'payment_method' => $paymentMethod,
                'amount' => $totalPrice,
                'fee' => 0,
                'user_id' => $uid,
            ]);

            // 2. Create Order record
            $order = Order::create([
                'user_id' => $uid,
                'transaction_id' => $transaction->id,
                'order_type' => $transactionType,
                'description' => "Order placed via {$orderSource}",
                'reference' => Str::uuid()->toString(),
                'order_no' => 'ORD-' . strtoupper(Str::random(8)),
                'order_source' => $orderSource,
                'total_price' => $totalPrice,
                'total_delivery_cost' => 0,
                'order_status' => Utils::STATUS_CREATED,
                'payment_status' => Utils::PAYMENT_STATUS_UNPAID,
                'payment_method' => $paymentMethod,
                'payment_gateway' => $paymentGateway,
                'delivery_method' => $deliveryMethod,
                'delivery_status' => 'PENDING',
                'amount_due' => $totalPrice,
                'amount_collected' => 0,
                'coupon_applied' => !empty($customerCart->getCouponsApplied()) ? json_encode($customerCart->getCouponsApplied()) : null,
            ]);

            DeliveryEvent::create([
                'order_id' => $order->id,
                'new_status' => 'PENDING',
                'changed_by_type' => 'SYSTEM',
                'notes' => 'Order created',
            ]);

            // 3. Create OrderProduct line items
            foreach ($products as [$product, $qty]) {
                $lineAmount = ((float) $product->price) * $qty;

                OrderProduct::create([
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'quantity' => $qty,
                    'amount' => $lineAmount,
                    'reference' => Str::uuid()->toString(),
                ]);

            }

            return $order;
        });
    }

    /**
     * Deduct inventory exactly once when an order becomes paid.
     */
    public function deductStockForPaidOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('orderProducts')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->stock_deducted) {
                return;
            }

            foreach ($lockedOrder->orderProducts as $line) {
                $product = Product::whereKey($line->product_id)->lockForUpdate()->first();
                $quantity = (int) $line->quantity;

                if (!$product || $product->quantity < $quantity) {
                    $productTitle = $product?->title ?: 'one or more products';
                    throw new Exception("Insufficient stock for {$productTitle}.");
                }

                $product->decrement('quantity', $quantity);
            }

            $lockedOrder->forceFill(['stock_deducted' => true])->save();
        });
    }

    /**
     * Prepare payment details object for OPay checkout in legacy OrderController.
     */
    public function prepareOrderPaymentDetails(Order $order): Payment
    {
        $order->loadMissing('user');
        $user = $order->user;

        $amount = new Amount((float) $order->total_price);
        $userInfo = new UserInfo(
            $user->email ?? 'customer@stwisenterprise.com',
            $user->phone ?? '08000000000',
            $user->name ?? 'Customer'
        );
        $product = new PaymentProduct("Order #{$order->order_no}", $order->reference);

        return new Payment($amount, $userInfo, $product);
    }
}
