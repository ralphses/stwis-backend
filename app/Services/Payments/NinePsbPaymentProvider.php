<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\PaymentAttempt;
use Illuminate\Http\Request;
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
        throw new RuntimeException('9PSB payment initiation is awaiting the confirmed production contract.');
    }

    public function verifyPayment(Order $order, PaymentAttempt $attempt): array
    {
        $this->guard();
        throw new RuntimeException('9PSB payment verification is awaiting the confirmed production contract.');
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
    }
}
