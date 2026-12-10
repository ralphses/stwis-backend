<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\OrderShippingService;
use App\Services\PaymentService;
use App\Services\ProductService;
use App\Services\GeneralSettingsService;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderApiController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;
    protected OrderShippingService $orderShippingService;
    protected PaymentService $paymentService;
    protected ProductService $productService;
    protected GeneralSettingsService $generalSettingsService;

    public function __construct(
        CartService $cartService,
        OrderService $orderService,
        OrderShippingService $orderShippingService,
        PaymentService $paymentService,
        ProductService $productService,
        GeneralSettingsService $generalSettingsService
    ) {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->orderShippingService = $orderShippingService;
        $this->paymentService = $paymentService;
        $this->productService = $productService;
        $this->generalSettingsService = $generalSettingsService;
    }

    /**
     * List orders for the authenticated user or all orders for admins.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Authentication required'
                ], 401);
            }

            $query = $this->orderService->getOrdersQueryBasedOnUserRole($user);

            if ($request->filled('search')) {
                $query = $this->orderService->searchOrders($query, $request->input('search'));
            }

            if ($request->filled('payment_status')) {
                if (strtolower((string) $request->input('payment_status')) !== 'all') {
                    $query->where('payment_status', $request->input('payment_status'));
                }
            }

            $perPage = $request->integer('per_page', 20);
            $orders = $query->with(['orderProducts.product', 'user', 'shipping', 'transaction', 'deliveryAssignments', 'deliveryEvents'])
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            // Ensure shipping details are accessible directly on each order object
            $items = collect($orders->items())->map(function ($order) {
                if ($order->shipping) {
                    if (empty($order->shipping_address)) {
                        $order->shipping_address = $order->shipping->address;
                    }
                    if ($order->user) {
                        if (empty($order->user->phone) && !empty($order->shipping->phone)) {
                            $order->user->phone = $order->shipping->phone;
                        }
                        if (empty($order->user->name) && !empty($order->shipping->name)) {
                            $order->user->name = $order->shipping->name;
                        }
                    } else {
                        $order->user = (object)[
                            'name' => $order->shipping->name ?: 'Customer',
                            'phone' => $order->shipping->phone,
                            'email' => '',
                        ];
                    }
                }
                return $order;
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'orders' => $items,
                    'pagination' => [
                        'current_page' => $orders->currentPage(),
                        'last_page' => $orders->lastPage(),
                        'total' => $orders->total(),
                    ]
                ]
            ]);
        } catch (Exception $e) {
            Log::error("API Orders index error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch orders',
            ], 500);
        }
    }

    /**
     * Get single order by reference.
     */
    public function show(string $reference): JsonResponse
    {
        try {
            $order = Order::with(['orderProducts.product', 'user', 'transaction', 'shipping'])
                ->where('reference', $reference)
                ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $user = request()->user();
            if (!$user || (!in_array($user->role, [Utils::USER_ROLE_ADMIN, Utils::USER_ROLE_SUPER_ADMIN], true)
                && (int) $order->user_id !== (int) $user->id)) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }

            if ($order->shipping) {
                if (empty($order->shipping_address)) {
                    $order->shipping_address = $order->shipping->address;
                }
                if ($order->user) {
                    if (empty($order->user->phone) && !empty($order->shipping->phone)) {
                        $order->user->phone = $order->shipping->phone;
                    }
                    if (empty($order->user->name) && !empty($order->shipping->name)) {
                        $order->user->name = $order->shipping->name;
                    }
                } else {
                    $order->user = (object)[
                        'name' => $order->shipping->name ?: 'Customer',
                        'phone' => $order->shipping->phone,
                        'email' => '',
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $order
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve order',
            ], 500);
        }
    }

    /**
     * Place order.
     */
    public function place(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
            'state' => 'required|string',
            'lga' => 'required|string',
            'address' => 'required|string',
            'delivery_method' => 'nullable|string',
            'payment_method' => 'required|string|in:online,on_delivery,whatsapp',
            'payment_gateway' => 'nullable|string|in:opay,9psb',
            'notes' => 'nullable|string|max:1000',
            'items' => 'nullable|array|max:50',
            'items.*.reference' => 'nullable|string|max:191',
            'items.*.product' => 'nullable|string|max:191',
            'items.*.product_reference' => 'nullable|string|max:191',
            'items.*.quantity' => 'nullable|integer|min:1|max:100',
        ]);

        try {
            if ($validated['payment_method'] === 'online' && empty($validated['payment_gateway'])) {
                return response()->json(['success' => false, 'message' => 'Select an online payment provider.'], 422);
            }
            $isWhatsapp = $validated['payment_method'] === 'whatsapp';
            if ($isWhatsapp && !$this->generalSettingsService->getWhatsappOrderNumber()) {
                return response()->json(['success' => false, 'message' => 'WhatsApp checkout is not configured.'], 422);
            }

            $channel = match ($validated['payment_method']) {
                'online' => $validated['payment_gateway'] === '9psb' ? 'nine_psb' : 'opay',
                'on_delivery' => 'on_delivery',
                'whatsapp' => 'whatsapp',
            };
            if (!$this->generalSettingsService->isPaymentChannelEnabled($channel)) {
                return response()->json(['success' => false, 'message' => 'This payment channel is currently unavailable.'], 422);
            }
            $cartReference = $request->header('X-Cart-Reference', $request->get('cart_reference', ''));
            $customerCart = $this->cartService->getCartItems($cartReference);
            $rawItems = method_exists($customerCart, 'getItems') ? $customerCart->getItems() : [];

            // Fallback 1: If cart is empty, check database cache for any user_cart_{userId}_* if user is authenticated
            if (empty($rawItems) && (auth()->check() || $request->user())) {
                $uid = auth()->id() ?? $request->user()?->id;
                $cachedRecord = \Illuminate\Support\Facades\DB::table('cache')
                    ->where('key', 'like', "user_cart_{$uid}_%")
                    // The Laravel database cache table has no created_at column.
                    // Expiration is the available timestamp-like field and keeps
                    // the newest active cart fallback first.
                    ->orderByDesc('expiration')
                    ->first();
                if ($cachedRecord) {
                    $cachedCart = \Illuminate\Support\Facades\Cache::get($cachedRecord->key);
                    if ($cachedCart && method_exists($cachedCart, 'getItems') && !empty($cachedCart->getItems())) {
                        $customerCart = $cachedCart;
                        $rawItems = $customerCart->getItems();
                    }
                }
            }

            // Fallback 2: Check submitted items directly in the payload from checkout
            $submittedItems = $request->input('items', []);
            if (empty($rawItems) && !empty($submittedItems) && is_array($submittedItems)) {
                $itemsArray = [];
                foreach ($submittedItems as $item) {
                    $ref = $item['reference'] ?? ($item['product'] ?? ($item['product_reference'] ?? null));
                    $qty = (int) ($item['quantity'] ?? 1);
                    if ($ref && $qty > 0) {
                        $itemsArray[$ref] = $qty;
                    }
                }

                if (!empty($itemsArray)) {
                    $cartProducts = $this->productService->getCartProducts($itemsArray);
                    $calculatedTotal = $cartProducts->reduce(fn(float $total, $item) => $total + $item->getAmount(), 0);

                    if ($calculatedTotal <= 0) {
                        $products = \App\Models\Product::whereIn('reference', array_keys($itemsArray))->get();
                        foreach ($products as $p) {
                            $qty = $itemsArray[$p->reference] ?? 1;
                            $calculatedTotal += ((float) $p->price) * $qty;
                        }
                    }

                    $customerCart = new \App\Utils\CustomerCart(
                        $itemsArray,
                        auth()->id() ?? ($request->user()?->id ?? 0),
                        $cartReference ?: \Illuminate\Support\Str::uuid()->toString()
                    );
                    $customerCart->setTotal($calculatedTotal);
                    $rawItems = $itemsArray;

                    if ($cartReference) {
                        $this->cartService->updateCartItems($itemsArray, $cartReference);
                    }
                }
            }

            if (empty($rawItems)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your cart is empty'
                ], 400);
            }

            $currentUser = $request->user();
            if (!$currentUser) {
                $currentUser = User::where('email', $validated['email'])->first();
                if ($currentUser) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please sign in before ordering with this email address.'
                    ], 409);
                }

                $fullName = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
                $currentUser = User::create([
                    'reference' => \Illuminate\Support\Str::uuid()->toString(),
                    'name' => $fullName ?: 'Customer',
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'password' => bcrypt(\Illuminate\Support\Str::random(32)),
                    'role' => Utils::USER_ROLE_CUSTOMER,
                    'status' => Utils::USER_STATUS_ACTIVE,
                ]);
            }

            $paymentMethod = match ($validated['payment_method']) {
                'on_delivery' => Utils::PAYMENT_METHOD_ON_DELIVERY,
                'whatsapp' => Utils::PAYMENT_METHOD_WHATSAPP,
                default => Utils::PAYMENT_METHOD_ONLINE,
            };

            $order = $this->orderService->placeOrder(
                $customerCart,
                $isWhatsapp ? Utils::ORDER_SOURCE_WHATSAPP : Utils::ORDER_SOURCE_WEB,
                Utils::TRANSACTION_TYPE_PURCHASE,
                $currentUser->id,
                $paymentMethod,
                $validated['delivery_method'] ?? null
                , $validated['payment_gateway'] ?? null
            );

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not create order'
                ], 500);
            }

            // Create shipping entry
            $fullName = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
            $shippingData = array_merge($validated, [
                'name' => $fullName ?: ($request->input('name') ?: 'Customer'),
                'address2' => $request->input('address2', ''),
                'landmark' => $request->input('landmark', $validated['address'] ?? ''),
                'additionalInfo' => $request->input('additionalInfo', $validated['notes'] ?? ''),
            ]);
            $this->orderShippingService->createShipping($shippingData, $order);

            // Clear cart
            $this->cartService->clearCart($cartReference);

            $paymentResult = ['payment_url' => null];
            if ($paymentMethod !== Utils::PAYMENT_METHOD_ON_DELIVERY && !$isWhatsapp) {
                $paymentResult = $this->paymentService->initiateForOrder($order, $validated['payment_gateway'] ?? 'opay', 'ONLINE_CHECKOUT', [
                    'name' => $shippingData['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                ]);
            }

            $order->load(['orderProducts.product', 'shipping']);
            $whatsappItems = $order->orderProducts->map(function ($line) {
                $unitPrice = (float) $line->amount / max(1, (int) $line->quantity);
                return [
                    'title' => $line->product?->title ?: 'Product',
                    'quantity' => (int) $line->quantity,
                    'unit_price' => $unitPrice,
                    'line_amount' => (float) $line->amount,
                ];
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'data' => [
                    'order_reference' => $order->reference,
                    'order_no' => $order->order_no,
                    'total_price' => $order->total_price,
                    'status' => $order->order_status,
                    'payment_status' => $order->payment_status,
                    'payment_method' => $order->payment_method,
                    'delivery_status' => $order->delivery_status,
                    'amount_due' => $order->amount_due,
                    'payment_url' => $paymentResult['payment_url'] ?? null,
                    'payment_gateway' => $order->payment_gateway,
                    'attempt_reference' => $paymentResult['attempt_reference'] ?? null,
                    'whatsapp_phone' => $isWhatsapp ? $this->generalSettingsService->getWhatsappOrderNumber() : null,
                    'whatsapp_order' => $isWhatsapp ? [
                        'order_reference' => $order->reference,
                        'order_no' => $order->order_no,
                        'total_price' => (float) $order->total_price,
                        'items' => $whatsappItems,
                        'customer' => [
                            'name' => $shippingData['name'],
                            'phone' => $validated['phone'],
                            'email' => $validated['email'],
                        ],
                        'delivery' => [
                            'address' => $shippingData['address'] ?? '',
                            'address2' => $shippingData['address2'] ?? '',
                            'landmark' => $shippingData['landmark'] ?? '',
                            'lga' => $shippingData['lga'] ?? '',
                            'state' => $shippingData['state'] ?? '',
                            'notes' => $shippingData['additionalInfo'] ?? '',
                        ],
                    ] : null,
                ]
            ]);
        } catch (\Throwable $e) {
            Log::error("API place order error: " . $e->getMessage(), [
                'payment_method' => $request->input('payment_method'),
                'payment_gateway' => $request->input('payment_gateway'),
                'cart_reference' => $request->input('cart_reference'),
                'trace' => $e->getTraceAsString(),
            ]);
            $rawMessage = $e->getMessage();
            $message = match (true) {
                str_contains($rawMessage, 'payment_attempts') || str_contains($rawMessage, 'payment_gateway')
                    || str_contains($rawMessage, 'delivery_payment_gateway')
                    => 'Payment database updates are not applied on the server. Run the latest Laravel migrations and try again.',
                str_contains($rawMessage, 'Insufficient stock') || str_contains($rawMessage, 'unavailable')
                    => $rawMessage,
                str_contains($rawMessage, 'cart is empty')
                    => 'Your cart is empty or has expired. Refresh the cart and try again.',
                str_contains($rawMessage, '9PSB') || str_contains($rawMessage, 'OPay')
                    => $rawMessage,
                app()->environment('local')
                    => $rawMessage,
                default
                    => 'Order placement failed. Please try again or choose another payment method.',
            };

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 500);
        }
    }

    /**
     * Update order status / fulfillment (Admin action).
     */
    public function updateStatus(Request $request, string $idOrRef): JsonResponse
    {
        try {
            $order = Order::where('reference', $idOrRef)
                ->orWhere('id', is_numeric($idOrRef) ? (int)$idOrRef : -1)
                ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found',
                ], 404);
            }

            $validated = $request->validate([
                'order_status' => 'nullable|string|in:CREATED,CONFIRMED,PROCESSING,READY_FOR_DISPATCH,ASSIGNED,OUT_FOR_DELIVERY,DELIVERED,DELIVERY_FAILED,CANCELLED,CANCELED,RETURNED',
                'status' => 'nullable|string|in:CREATED,CONFIRMED,PROCESSING,READY_FOR_DISPATCH,ASSIGNED,OUT_FOR_DELIVERY,DELIVERED,DELIVERY_FAILED,CANCELLED,CANCELED,RETURNED',
                'payment_status' => 'nullable|string|in:paid,unpaid',
            ]);

            $newStatus = $validated['order_status'] ?? ($validated['status'] ?? null);
            $previousOrderStatus = $order->order_status;
            if ($newStatus) {
                $order->order_status = $newStatus;
                $order->delivery_status = match ($newStatus) {
                    'ASSIGNED' => 'ASSIGNED',
                    'OUT_FOR_DELIVERY' => 'OUT_FOR_DELIVERY',
                    'DELIVERED' => 'DELIVERED',
                    'DELIVERY_FAILED' => 'FAILED',
                    default => $order->delivery_status ?: 'PENDING',
                };
            }

            if (($validated['payment_status'] ?? null) === Utils::PAYMENT_STATUS_PAID
                && $order->payment_status !== Utils::PAYMENT_STATUS_PAID) {
                try {
                    $this->paymentService->markOrderAsPaid($order);
                    $order->refresh();
                } catch (\Throwable $e) {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                    ], 422);
                }
            } elseif (($validated['payment_status'] ?? null) === Utils::PAYMENT_STATUS_UNPAID
                && $order->payment_status === Utils::PAYMENT_STATUS_PAID) {
                return response()->json([
                    'success' => false,
                    'message' => 'A paid order cannot be changed back to unpaid because its stock has already been deducted.',
                ], 422);
            } elseif (($validated['payment_status'] ?? null) === Utils::PAYMENT_STATUS_UNPAID) {
                $order->payment_status = Utils::PAYMENT_STATUS_UNPAID;
            }

            if (auth()->check()) {
                $order->processed_by = auth()->id();
            }

            $order->save();

            $order->deliveryEvents()->create([
                'previous_status' => $previousOrderStatus,
                'new_status' => $newStatus ?: $order->order_status,
                'changed_by_type' => 'ADMIN',
                'changed_by_id' => auth()->id(),
                'notes' => 'Admin status update',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order fulfillment status updated successfully',
                'data' => [
                    'id' => $order->id,
                    'reference' => $order->reference,
                    'order_status' => $order->order_status,
                    'payment_status' => $order->payment_status,
                    'delivery_status' => $order->delivery_status,
                ],
            ]);
        } catch (Exception $e) {
            Log::error("Failed to update order status: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status.',
            ], 500);
        }
    }
}
