<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\PaymentAttempt;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class OpayPaymentProvider implements PaymentProvider
{
    public function name(): string
    {
        return 'opay';
    }
    public function supportsOnlineCheckout(): bool
    {
        return true;
    }
    public function supportsDeliveryCollection(): bool
    {
        return true;
    }

    public function initiatePayment(Order $order, PaymentAttempt $attempt, array $customer = []): array
    {
        return app(PaymentService::class)->initiateOpayAttempt($order, $attempt, $customer);
    }

    public function verifyPayment(Order $order, PaymentAttempt $attempt): array
    {
        return app(PaymentService::class)->verifyOpayAttempt($order, $attempt);
    }

    public function processCallback(Request $request): array
    {
        return app(PaymentService::class)->processOpayCallback($request);
    }
}
