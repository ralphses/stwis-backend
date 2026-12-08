<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\PaymentAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class NinePsbPaymentProvider implements PaymentProvider
{
    public function name(): string
    {
        return '9psb';
    }
    public function supportsOnlineCheckout(): bool
    {
        return $this->enabled();
    }
    public function supportsDeliveryCollection(): bool
    {
        return $this->enabled();
    }

    public function initiatePayment(Order $order, PaymentAttempt $attempt, array $customer = []): array
    {
        $this->guard();
        $token = $this->authenticate();
        $amount = (float) $attempt->amount;
        if (strtolower((string) $this->setting('NINE_PSB_AMOUNT_UNIT', config('services.payment_gateways.nine_psb_amount_unit', 'naira'))) === 'kobo') {
            $amount = (int) round($amount * 100);
        }

        $payload = [
            'amount' => $amount,
            'narration' => $order->description ?: "Order #{$order->order_no}",
            'customer' => [
                'email' => $customer['email'] ?? $order->user?->email ?? 'customer@stwisenterprise.com',
                'name' => $customer['name'] ?? $order->user?->name ?? 'Customer',
                'phoneNo' => $customer['phone'] ?? $order->shipping?->phone ?? $order->user?->phone ?? '',
            ],
            'merchantReference' => $attempt->merchant_reference,
            'metaData' => [
                ['key' => 'orderReference', 'value' => $order->reference],
                ['key' => 'orderNumber', 'value' => $order->order_no],
            ],
            'callbackUrl' => url('/api/payment/webhooks/9psb'),
            'expiry' => (int) $this->setting('NINE_PSB_EXPIRY_MINUTES', config('services.payment_gateways.nine_psb_expiry_minutes', 30)),
        ];
        $businessCode = $this->setting('NINE_PSB_BUSINESS_CODE', config('services.payment_gateways.nine_psb_business_code'));
        if ($businessCode) $payload['businessCode'] = $businessCode;

        $response = Http::acceptJson()->withToken($token)->timeout(20)
            ->post($this->baseUrl() . '/initiate-payment', $payload);
        $data = $response->json() ?: [];
        if (!$response->successful()) {
            Log::error('9PSB payment initiation failed.', ['status' => $response->status(), 'response' => $data]);
            throw new RuntimeException($data['message'] ?? '9PSB payment initiation failed.');
        }

        $paymentUrl = data_get($data, 'data.paymentUrl')
            ?? data_get($data, 'data.payment_url')
            ?? data_get($data, 'data.checkoutUrl')
            ?? data_get($data, 'data.redirectUrl')
            ?? data_get($data, 'paymentUrl')
            ?? data_get($data, 'payment_url')
            ?? data_get($data, 'checkoutUrl')
            ?? data_get($data, 'redirectUrl');
        if (!$paymentUrl) {
            throw new RuntimeException('9PSB did not return a hosted payment URL.');
        }

        return [
            'success' => true,
            'payment_url' => $paymentUrl,
            'gateway_reference' => data_get($data, 'data.reference') ?? data_get($data, 'reference'),
            'gateway_order_no' => data_get($data, 'data.orderNumber') ?? data_get($data, 'orderNumber'),
            'order_reference' => $order->reference,
            'amount' => $order->total_price,
        ];
    }

    public function verifyPayment(Order $order, PaymentAttempt $attempt): array
    {
        $this->guard();
        $token = $this->authenticate();
        $response = Http::acceptJson()->withToken($token)->timeout(20)
            ->get($this->baseUrl() . '/verify-payment/' . urlencode($attempt->merchant_reference));
        $data = $response->json() ?: [];
        if (!$response->successful()) throw new RuntimeException($data['message'] ?? '9PSB payment verification failed.');

        $status = strtoupper((string) (data_get($data, 'data.status') ?? data_get($data, 'status') ?? 'PENDING'));
        if (in_array($status, ['SUCCESS', 'PAID', 'COMPLETED'], true)) {
            app(\App\Services\PaymentService::class)->markOrderAsPaid($order, $data);
            $attempt->update(['status' => 'PAID', 'verified_at' => now(), 'gateway_reference' => data_get($data, 'data.reference') ?? data_get($data, 'reference')]);
            return ['success' => true, 'status' => 'paid', 'order' => $order->fresh(), 'message' => 'Payment confirmed successfully.'];
        }
        if (in_array($status, ['FAILED', 'FAILURE', 'EXPIRED', 'REVERSED'], true)) {
            $attempt->update(['status' => $status === 'EXPIRED' ? 'EXPIRED' : 'FAILED', 'failure_reason' => $status]);
            return ['success' => true, 'status' => 'failed', 'order' => $order, 'message' => 'Payment failed or expired.'];
        }
        return ['success' => true, 'status' => 'pending', 'order' => $order, 'message' => 'Payment is awaiting confirmation.'];
    }

    public function processCallback(Request $request): array
    {
        $this->guard();
        throw new RuntimeException('9PSB callbacks are not enabled until their signature contract is confirmed.');
    }

    private function enabled(): bool
    {
        return filter_var(config('services.payment_gateways.nine_psb_enabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    private function guard(): void
    {
        if (!$this->enabled()) throw new RuntimeException('9PSB is not enabled.');
        if (!$this->setting('NINE_PSB_BASE_URL', config('services.payment_gateways.nine_psb_base_url')) || !$this->setting('NINE_PSB_PUBLIC_KEY', config('services.payment_gateways.nine_psb_public_key')) || !$this->setting('NINE_PSB_PRIVATE_KEY', config('services.payment_gateways.nine_psb_private_key'))) {
            throw new RuntimeException('9PSB is enabled but its API credentials are not configured.');
        }
    }

    private function authenticate(): string
    {
        $response = Http::acceptJson()->timeout(20)->post($this->baseUrl() . '/authenticate', [
            'privateKey' => $this->setting('NINE_PSB_PRIVATE_KEY', config('services.payment_gateways.nine_psb_private_key')),
            'publicKey' => $this->setting('NINE_PSB_PUBLIC_KEY', config('services.payment_gateways.nine_psb_public_key')),
        ]);
        $data = $response->json() ?: [];
        $token = data_get($data, 'data.token')
            ?? data_get($data, 'data.accessToken')
            ?? data_get($data, 'token')
            ?? data_get($data, 'accessToken');
        if (!$response->successful() || !$token) {
            throw new RuntimeException($data['message'] ?? '9PSB authentication failed or returned no access token.');
        }
        return (string) $token;
    }

    private function baseUrl(): string
    {
        $base = rtrim((string) $this->setting('NINE_PSB_BASE_URL', config('services.payment_gateways.nine_psb_base_url')), '/');
        return str_ends_with($base, '/payment-gateway/v1') ? $base : $base . '/payment-gateway/v1';
    }

    private function setting(string $key, mixed $configured): mixed
    {
        $runtimeValue = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        return $runtimeValue !== false && $runtimeValue !== '' && $runtimeValue !== null
            ? trim((string) $runtimeValue, " \t\n\r\0\x0B\"'")
            : $configured;
    }
}
