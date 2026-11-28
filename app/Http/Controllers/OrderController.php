<?php
// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\OrderShippingService;
use App\Utils\Payment\Payment;
use App\Utils\Utils;
use Http\Client\Exception\RequestException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;
    protected OrderShippingService $orderShippingService;

    public function __construct(CartService $cartService, OrderService $orderService, OrderShippingService $orderShippingService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->orderShippingService = $orderShippingService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response | RedirectResponse
    {
        try {
            $sorters = Utils::ORDER_SORT;
            $sort = $request->input('sort');
            $partner = $request->partner;
            $user = ($partner) ? User::query()->where("reference", $partner)->first() : $request->user();
            $search = $request->input('search');

            if (!$user) {
                return back()->with('error', "Invalid Request");
            }

            // Determine user role permissions
            $query = $this->orderService->getOrdersQueryBasedOnUserRole($user);

            // Search functionality
            $query = $this->orderService->searchOrders($query, $search);

            // Apply filters
            $this->orderService->applyFilters($query, $request);

            // Apply sorting if specified
            if ($sort && isset($sorters[$sort])) {
                $query->orderBy($sorters[$sort]);
            }

            // Keep the filter parameters in the pagination links
            $orders = $query->paginate(10)->withQueryString();

            return response()->view("dashboard.orders.index", compact('orders', 'sorters'));
        } catch (AuthorizationException $exception) {
            Log::error($exception->getMessage());
            return back()->with('invalid request');
        }
    }

    public function show(Request $request): Response | RedirectResponse
    {
        try {
            $order = Order::where('reference', $request->reference)->firstOrFail();
            return response()->view('dashboard.orders.show', compact('order'));
        } catch (ModelNotFoundException $exception) {
            Log::error("Could not find order with reference: $request->reference." . $exception->getMessage());
            return back()->with('error', "Invalid Request");
        }
    }

    public function process(Request $request): RedirectResponse
    {
        $result = $this->orderService->processOrder($request);

        if ($result === "Order processed") {
            return back()->with('success', $result);
        }

        return back()->with('error', $result);
    }



    //===================================================================//
    //----------------------CUSTOMER ROUTES-----------------------------//
    //===================================================================//

    public function place(OrderRequest $request)
    {
        $validatedData = $request->validated();

        $customerCart = $this->cartService->getCartItems();

        $order = $this->orderService->placeOrder($customerCart, Utils::ORDER_SOURCE_WEB, Utils::TRANSACTION_TYPE_PURCHASE);

        $this->orderShippingService->createShipping($validatedData, $order);

        // prepare payment details
        $orderDetails = $this->orderService->prepareOrderPaymentDetails($order);

        $paymentUrl = $this->performCheckout($orderDetails);

        return redirect($paymentUrl);
    }

    private function performCheckout(Payment $orderDetails)
    {
        $publicKey = env('OPAY_PUBLIC_KEY');
        $merchantId = env('OPAY_MERCHANT_ID');
        $url = env('CREATE_CASHIER_URL');
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $publicKey,
                'MerchantId' => $merchantId,
            ])->post($url, $orderDetails);

            $body = json_decode($response->body());
//            dd($orderDetails);
            return $body->data->cashierUrl;
        } catch (RequestException|ConnectionException $e) {
            return response()->json(['error' => 'Request failed', 'message' => $e->getMessage()], 500);
        }
    }
}
