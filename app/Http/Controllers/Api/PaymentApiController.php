<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaymentService;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentApiController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Initiate payment for an order and retrieve OPay Cashier URL.
     *
     * @param Request $request
     * @param string $reference
     * @return JsonResponse
     */
    public function initiate(Request $request, string $reference): JsonResponse
    {
        try {
            $order = Order::with(['orderProducts.product', 'user', 'shipping'])
                ->where('reference', $reference)
                ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found',
                ], 404);
            }

            if ($order->payment_method === Utils::PAYMENT_METHOD_ON_DELIVERY) {
                return response()->json([
                    'success' => false,
                    'message' => 'This order is configured for payment on delivery.',
                ], 422);
            }

            if (!$this->canAccessOrder($request, $order)) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }

            $result = $this->paymentService->initiatePayment($order);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment session created successfully',
                    'data' => [
                        'order_reference' => $order->reference,
                        'order_no' => $order->order_no,
                        'amount' => $order->total_price,
                        'payment_url' => $result['payment_url'],
                        'gateway_order_no' => $result['gateway_order_no'] ?? null,
                    ],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Could not initialize payment',
            ], 400);
        } catch (Exception $e) {
            Log::error("API payment initiation error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment could not be initialized.',
            ], 500);
        }
    }

    /**
     * Check payment status and synchronize order payment state.
     *
     * @param Request $request
     * @param string $reference
     * @return JsonResponse
     */
    public function status(Request $request, string $reference): JsonResponse
    {
        try {
            $order = Order::with(['orderProducts.product', 'shipping'])
                ->where('reference', $reference)
                ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found',
                ], 404);
            }

            if (!$this->canAccessOrder($request, $order)) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }

            $result = $this->paymentService->verifyPaymentStatus($order);

            return response()->json([
                'success' => $result['success'],
                'status' => $result['status'] ?? 'unknown',
                'message' => $result['message'] ?? '',
                'data' => [
                    'order_reference' => $order->reference,
                    'order_no' => $order->order_no,
                    'total_price' => $order->total_price,
                    'payment_status' => $order->fresh()->payment_status,
                    'order_status' => $order->fresh()->order_status,
                ],
            ]);
        } catch (Exception $e) {
            Log::error("API payment status error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed.',
            ], 500);
        }
    }

    /**
     * Webhook endpoint to receive payment updates from OPay.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function webhook(Request $request): JsonResponse
    {
        try {
            $result = $this->paymentService->processWebhook($request);
            return response()->json($result);
        } catch (Exception $e) {
            Log::error("Payment webhook error: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Webhook processing failed.',
            ], 500);
        }
    }

    private function canAccessOrder(Request $request, Order $order): bool
    {
        $user = $request->user();
        if (!$user) {
            return false;
        }

        if (in_array($user->role, [Utils::USER_ROLE_ADMIN, Utils::USER_ROLE_SUPER_ADMIN], true)) {
            return true;
        }

        return (int) $order->user_id === (int) $user->id;
    }
}
