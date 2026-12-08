<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\PaymentAttempt;
use Illuminate\Http\Request;

interface PaymentProvider
{
    public function name(): string;
    public function supportsOnlineCheckout(): bool;
    public function supportsDeliveryCollection(): bool;
    public function initiatePayment(Order $order, PaymentAttempt $attempt, array $customer = []): array;
    public function verifyPayment(Order $order, PaymentAttempt $attempt): array;
    public function processCallback(Request $request): array;
}
