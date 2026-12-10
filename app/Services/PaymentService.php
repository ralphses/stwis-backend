<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use App\Models\PaymentAttempt;
use App\Services\Payments\PaymentProviderRegistry;
use App\Utils\Utils;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    protected string $createCashierUrl;
    protected string $statusUrl;
    protected string $publicKey;
    protected string $secretKey;
    protected string $merchantId;

    public function __construct()
    {
        $this->createCashierUrl = $this->runtimeSetting('OPAY_CREATE_URL', config('services.payment_gateways.opay_create_url', 'https://testapi.opaycheckout.com/api/v1/international/cashier/create'));
        $this->statusUrl = $this->runtimeSetting('OPAY_STATUS_URL', config('services.payment_gateways.opay_status_url', 'https://testapi.opaycheckout.com/api/v1/international/cashier/status'));
        $this->publicKey = $this->runtimeSetting('OPAY_PUBLIC_KEY', config('services.payment_gateways.opay_public_key', ''));
        $this->secretKey = $this->runtimeSetting('OPAY_SECRET_KEY', config('services.payment_gateways.opay_secret_key', '')) ?: $this->runtimeSetting('OPAY_SECRETE_KEY', '');
        $this->merchantId = $this->runtimeSetting('OPAY_MERCHANT_ID', config('services.payment_gateways.opay_merchant_id', ''));
    }

    /** Create and initiate a provider-neutral payment attempt. */
    public function initiateForOrder(Order $order, string $provider, string $purpose = 'ONLINE_CHECKOUT', array $customer = []): array
    {
        $registry = app(PaymentProviderRegistry::class);
        if (!$registry->enabled($provider, $purpose)) {
            return ['success' => false, 'message' => strtoupper($provider) . ' is not enabled.', 'payment_url' => null];
        }

        $attempt = $order->paymentAttempts()->create([
            'provider' => strtolower($provider),
            'purpose' => $purpose,
            'status' => 'CREATED',
            'amount' => $order->amount_due ?: $order->total_price,
            'currency' => 'NGN',
            // OPay accepts references from 1-50 characters. Keep the UUID
            // traceable while leaving room for provider and uniqueness suffixes.
            'merchant_reference' => substr($order->reference, 0, 36)
                . '-' . substr(strtolower($provider), 0, 4)
                . '-' . strtoupper(bin2hex(random_bytes(3))),
            'initiated_at' => now(),
        ]);
        try {
            $result = $registry->get($provider)->initiatePayment($order, $attempt, $customer);
        } catch (\Throwable $e) {
            Log::error('Payment provider initiation failed.', [
                'provider' => strtolower($provider),
                'purpose' => $purpose,
                'order_reference' => $order->reference,
                'error' => $e->getMessage(),
            ]);
            $result = [
                'success' => false,
                'message' => $e->getMessage(),
                'payment_url' => null,
            ];
        }
        $attempt->update([
            'status' => ($result['success'] ?? false) ? 'PENDING' : 'FAILED',
            'payment_url' => $result['payment_url'] ?? null,
            'gateway_reference' => $result['gateway_reference'] ?? null,
            'gateway_order_number' => $result['gateway_order_no'] ?? null,
            'failure_reason' => ($result['success'] ?? false) ? null : ($result['message'] ?? 'Payment initiation failed'),
        ]);
        return array_merge($result, ['attempt_reference' => $attempt->merchant_reference, 'provider' => strtolower($provider)]);
    }

    private function runtimeSetting(string $key, mixed $configured = ''): string
    {
        $runtimeValue = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        $value = ($runtimeValue !== false && $runtimeValue !== null && $runtimeValue !== '')
            ? $runtimeValue
            : ($configured ?? '');
        return trim((string) $value, " \t\n\r\0\x0B\"'");
    }

    public function initiateOpayAttempt(Order $order, PaymentAttempt $attempt, array $customer = []): array
    {
        $result = $this->initiatePayment($order, array_merge($customer, ['gateway_reference' => $attempt->merchant_reference]));
        if ($result['success'] ?? false) {
            $attempt->update(['gateway_order_number' => $result['gateway_order_no'] ?? null]);
        }
        return $result;
    }

    public function verifyOpayAttempt(Order $order, PaymentAttempt $attempt): array
    {
        return $this->verifyPaymentStatus($order);
    }

    public function verifyAttempt(Order $order, PaymentAttempt $attempt): array
    {
        return app(PaymentProviderRegistry::class)->get($attempt->provider)->verifyPayment($order, $attempt);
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
            if ($this->merchantId === '') {
                throw new Exception('OPay MerchantId is not loaded by the backend process.');
            }
            if ($order->payment_method === Utils::PAYMENT_METHOD_ON_DELIVERY) {
                return [
                    'success' => false,
                    'message' => 'This order is configured for payment on delivery.',
                    'payment_url' => null,
                ];
            }
            $frontendUrl = rtrim(trim((string) env('FRONTEND_URL', 'https://stwis.com')), '/');
            if (!preg_match('/^https:\/\/[^\s]+$/i', $frontendUrl)) {
                $frontendUrl = 'https://stwis.com';
            }
            $returnUrl = $extraData['return_url'] ?? ($frontendUrl . '/checkout/payment-status?reference=' . $order->reference);
            $callbackUrl = $extraData['callback_url'] ?? url('/api/payment/webhook');
            $cancelUrl = trim((string) env('OPAY_CANCEL_URL', $frontendUrl . '/checkout'));
            if (!preg_match('/^https:\/\/[^\s]+$/i', $cancelUrl)) {
                $cancelUrl = 'https://stwis.com/checkout';
            }

            // Resolve customer info
            $order->loadMissing(['user', 'shipping']);
            $user = $order->user;
            $shipping = $order->shipping;

            $customerEmail = $extraData['email'] ?? ($user->email ?? 'customer@stwisenterprise.com');
            $customerPhone = $extraData['phone'] ?? ($user->phone ?? ($shipping->phone ?? '08000000000'));
            $customerName = $extraData['name'] ?? ($user->name ?? ($shipping->name ?? 'Valued Customer'));

            // Amount in kobo (total * 100)
            $totalAmountKobo = (int) round((float) $order->total_price * 100);

            $gatewayReference = $extraData['gateway_reference'] ?? $order->reference;
            $payload = [
                'reference' => $gatewayReference,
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
                    'reference' => $gatewayReference,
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
                'reference' => $order->paymentAttempts()->latest()->value('merchant_reference') ?: $order->reference,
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
                    $order->paymentAttempts()->latest()->first()?->update(['status' => 'PAID', 'verified_at' => now(), 'gateway_reference' => $data['data']['transactionId'] ?? null]);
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
        DB::transaction(function () use ($order) {
            app(OrderService::class)->deductStockForPaidOrder($order);

            $order->update([
                'payment_status' => Utils::PAYMENT_STATUS_PAID,
                'order_status' => Utils::STATUS_PENDING,
                'amount_due' => 0,
            ]);

            if ($order->transaction_id) {
                Transaction::where('id', $order->transaction_id)->update([
                    'status' => Utils::STATUS_COMPLETED,
                ]);
            }
        });
    }

    /**
     * Handle asynchronous webhook notification from OPay.
     *
     * @param Request $request
     * @return array
     */
    public function processWebhook(Request $request): array
    {
        return $this->processOpayCallback($request);
    }

    public function processOpayCallback(Request $request): array
    {
        $body = $request->json()->all();
        $payload = $body['payload'] ?? [];
        $signature = (string) ($body['sha512'] ?? '');
        if (!$payload || !$signature || $this->secretKey === '') throw new Exception('Invalid payment webhook signature.');

        $canonical = sprintf(
            '{Amount:"%s",Currency:"%s",Reference:"%s",Refunded:%s,Status:"%s",Timestamp:"%s",Token:"%s",TransactionID:"%s"}',
            $payload['amount'] ?? '', $payload['currency'] ?? '', $payload['reference'] ?? '',
            !empty($payload['refunded']) ? 'true' : 'false', $payload['status'] ?? '',
            $payload['timestamp'] ?? '', $payload['token'] ?? '', $payload['transactionId'] ?? ''
        );
        if (!hash_equals(strtolower(hash_hmac('sha3-512', $canonical, $this->secretKey)), strtolower($signature))) {
            throw new Exception('Invalid payment webhook signature.');
        }

        $reference = $payload['reference'] ?? null;
        $status = strtoupper((string) ($payload['status'] ?? ''));

        if (!$reference) {
            return ['success' => false, 'message' => 'Missing reference in webhook payload'];
        }

        $attempt = PaymentAttempt::where('merchant_reference', $reference)->first();
        $order = $attempt?->order ?: Order::where('reference', $reference)->first();
        if (!$order) {
            return ['success' => false, 'message' => 'Order not found'];
        }
        if (($payload['currency'] ?? 'NGN') !== 'NGN' || ($attempt && (int) round((float) $attempt->amount * 100) !== (int) ($payload['amount'] ?? -1))) {
            throw new Exception('Payment amount or currency mismatch.');
        }

        if ($status === 'SUCCESS' && empty($payload['refunded'])) {
            // Do not trust the callback body. Confirm the status directly with OPay.
            $verification = $this->verifyPaymentStatus($order);
            if (!$verification['success'] || ($verification['status'] ?? '') !== 'paid') {
                throw new Exception('Payment could not be verified.');
            }

            $attempt?->update(['status' => 'PAID', 'gateway_reference' => $payload['transactionId'] ?? null, 'verified_at' => now()]);
            return ['success' => true, 'message' => 'Order payment recorded successfully'];
        }

        $attempt?->update(['status' => in_array($status, ['FAILED', 'CLOSE'], true) ? 'FAILED' : 'PENDING']);
        return ['success' => true, 'message' => 'Webhook received with status: ' . $status];
    }

    public function processProviderCallback(string $provider, Request $request): array
    {
        return app(PaymentProviderRegistry::class)->get($provider)->processCallback($request);
    }
}
