<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected string $createCashierUrl;
    protected string $statusUrl;
    protected string $publicKey;
    protected string $secretKey;
    protected string $merchantId;

    public function __construct()
    {
        $this->createCashierUrl = env('CREATE_CASHIER_URL', 'https://testapi.opaycheckout.com/api/v1/international/cashier/create');
        $this->statusUrl = env('OPAY_STATUS_URL', 'https://testapi.opaycheckout.com/api/v1/international/cashier/status');
        $this->publicKey = env('OPAY_PUBLIC_KEY', '');
        $this->secretKey = env('OPAY_SECRETE_KEY', '');
        $this->merchantId = env('OPAY_MERCHANT_ID', '');
    }

    /**
     * Initiate an OPay Cashier payment session for an order.
     *
     * @param Order $order
     * @param array $extraData
     * @return array
     */
    public function initiatePayment(Order $order, array $extraData = []): array
    {
        try {
            if ($order->payment_method === Utils::PAYMENT_METHOD_ON_DELIVERY) {
                return [
                    'success' => false,
                    'message' => 'This order is configured for payment on delivery.',
                    'payment_url' => null,
                ];
            }
            $frontendUrl = rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/');
            $returnUrl = $extraData['return_url'] ?? ($frontendUrl . '/checkout/payment-status?reference=' . $order->reference);
            $callbackUrl = $extraData['callback_url'] ?? url('/api/payment/webhook');
            $cancelUrl = $extraData['cancel_url'] ?? ($frontendUrl . '/checkout');

            // Resolve customer info
            $order->loadMissing(['user', 'shipping']);
            $user = $order->user;
            $shipping = $order->shipping;

            $customerEmail = $extraData['email'] ?? ($user->email ?? 'customer@stwisenterprise.com');
            $customerPhone = $extraData['phone'] ?? ($user->phone ?? ($shipping->phone ?? '08000000000'));
            $customerName = $extraData['name'] ?? ($user->name ?? ($shipping->name ?? 'Valued Customer'));

            // Amount in kobo (total * 100)
            $totalAmountKobo = (int) round((float) $order->total_price * 100);

            $payload = [
                'reference' => $order->reference,
                'amount' => [
                    'total' => (string) $totalAmountKobo,
                    'currency' => 'NGN',
                ],
                'country' => 'NG',
                'returnUrl' => $returnUrl,
                'callbackUrl' => $callbackUrl,
                'cancelUrl' => $cancelUrl,
                'userInfo' => [
                    'userEmail' => $customerEmail,
                    'userMobile' => $customerPhone,
                    'userName' => $customerName,
                ],
                'product' => [
                    'description' => $order->description ?: "Order #{$order->order_no}",
                    'name' => "Order #{$order->order_no}",
                    'reference' => $order->reference,
                ],
            ];

            Log::info("Initiating OPay payment for order {$order->reference}", [
                'amount' => $totalAmountKobo,
                'merchant_id_present' => $this->merchantId !== '',
            ]);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $this->publicKey,
                'MerchantId' => $this->merchantId,
            ])->timeout(15)->post($this->createCashierUrl, $payload);

            $data = $response->json();

            if ($response->successful() && isset($data['code']) && $data['code'] === '00000') {
                $cashierUrl = $data['data']['cashierUrl'] ?? null;
                $gatewayOrderNo = $data['data']['orderNo'] ?? null;

                return [
                    'success' => true,
                    'payment_url' => $cashierUrl,
                    'gateway_order_no' => $gatewayOrderNo,
                    'order_reference' => $order->reference,
                    'amount' => $order->total_price,
                ];
            }

            Log::error("OPay cashier initialization failed: " . json_encode($data));
            return [
                'success' => false,
                'message' => $data['message'] ?? 'Failed to initialize payment gateway',
                'payment_url' => null,
            ];
        } catch (Exception $e) {
            Log::error("Payment initialization exception: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unable to initialize payment at this time.',
                'payment_url' => null,
            ];
        }
    }

    /**
     * Query OPay to check and synchronize payment status for an order.
     *
     * @param Order $order
     * @return array
     */
    public function verifyPaymentStatus(Order $order): array
    {
        try {
            if ($this->secretKey === '' || $this->merchantId === '') {
                Log::error('Payment verification is not configured.');
                return [
                    'success' => false,
                    'status' => 'error',
                    'message' => 'Payment verification is unavailable.',
                ];
            }

            // If already marked as paid locally, return current status
            if ($order->payment_status === Utils::PAYMENT_STATUS_PAID) {
                return [
                    'success' => true,
                    'status' => 'paid',
                    'order' => $order,
                    'message' => 'Payment has been confirmed',
                ];
            }

            $payload = [
                'country' => 'NG',
                'reference' => $order->reference,
            ];

            ksort($payload);
            $jsonBody = json_encode($payload);
            $signature = hash_hmac('sha512', $jsonBody, $this->secretKey);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $signature,
                'MerchantId' => $this->merchantId,
            ])->timeout(15)->withBody($jsonBody, 'application/json')->post($this->statusUrl);

            $data = $response->json();
            Log::info("OPay status verification completed for {$order->reference}", [
                'code' => $data['code'] ?? null,
                'status' => $data['data']['status'] ?? null,
            ]);

            if ($response->successful() && isset($data['code']) && $data['code'] === '00000') {
                $opayStatus = strtoupper($data['data']['status'] ?? 'INITIAL');

                if ($opayStatus === 'SUCCESS') {
                    $this->markOrderAsPaid($order, $data['data']);
                    return [
                        'success' => true,
                        'status' => 'paid',
                        'order' => $order->fresh(),
                        'message' => 'Payment confirmed successfully!',
                    ];
                } elseif ($opayStatus === 'FAILED' || $opayStatus === 'CLOSE') {
                    return [
                        'success' => true,
                        'status' => 'failed',
                        'order' => $order,
                        'message' => 'Payment failed or was canceled.',
                    ];
                } else {
                    return [
                        'success' => true,
                        'status' => 'pending',
                        'order' => $order,
                        'message' => 'Payment is awaiting confirmation.',
                    ];
                }
            }

            return [
                'success' => false,
                'status' => 'unknown',
                'order' => $order,
                'message' => $data['message'] ?? 'Unable to verify payment with gateway',
            ];
        } catch (Exception $e) {
            Log::error("Payment verification exception: " . $e->getMessage());
            return [
                'success' => false,
                'status' => 'error',
                'message' => 'Unable to verify payment at this time.',
            ];
        }
    }

    /**
     * Mark an order and its associated transaction as paid.
     *
     * @param Order $order
     * @param array $gatewayData
     */
    public function markOrderAsPaid(Order $order, array $gatewayData = []): void
    {
        $order->update([
            'payment_status' => Utils::PAYMENT_STATUS_PAID,
            'order_status' => Utils::STATUS_PENDING, // Ready for processing / fulfillment
            'amount_due' => 0,
        ]);

        if ($order->transaction_id) {
            Transaction::where('id', $order->transaction_id)->update([
                'status' => Utils::STATUS_COMPLETED,
            ]);
        }
    }

    /**
     * Handle asynchronous webhook notification from OPay.
     *
     * @param Request $request
     * @return array
     */
    public function processWebhook(Request $request): array
    {
        $merchantId = (string) $request->header('merchantId', '');
        if (!$merchantId || !hash_equals((string) $this->merchantId, $merchantId)) {
            Log::warning('Rejected payment webhook with invalid merchant ID.');
            throw new Exception('Invalid payment webhook.');
        }

        if (!$request->header('X-Opay-Tranid')) {
            Log::warning('Rejected payment webhook without transaction ID.');
            throw new Exception('Invalid payment webhook.');
        }

        $payload = $request->json()->all();
        Log::info('Received OPay webhook notification.', [
            'transaction_id' => $request->header('X-Opay-Tranid'),
            'status' => $payload['status'] ?? null,
        ]);

        $reference = $payload['reference']
            ?? $payload['outOrderNo']
            ?? $payload['orderNo']
            ?? ($payload['data']['reference'] ?? null);
        $status = strtoupper($payload['status'] ?? ($payload['data']['status'] ?? ''));

        if (!$reference) {
            return ['success' => false, 'message' => 'Missing reference in webhook payload'];
        }

        $order = Order::where('reference', $reference)->first();
        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }

        if ($status === 'SUCCESS') {
            // Do not trust the callback body. Confirm the status directly with OPay.
            $verification = $this->verifyPaymentStatus($order);
            if (!$verification['success'] || ($verification['status'] ?? '') !== 'paid') {
                throw new Exception('Payment could not be verified.');
            }

            return ['success' => true, 'message' => 'Order payment recorded successfully'];
        }

        return ['success' => true, 'message' => 'Webhook received with status: ' . $status];
    }
}
