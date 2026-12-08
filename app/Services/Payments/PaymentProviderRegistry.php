<?php

namespace App\Services\Payments;

use RuntimeException;

class PaymentProviderRegistry
{
    public function get(string $provider): PaymentProvider
    {
        return match (strtolower($provider)) {
            'opay' => app(OpayPaymentProvider::class),
            '9psb' => app(NinePsbPaymentProvider::class),
            default => throw new RuntimeException('Unsupported payment provider.'),
        };
    }

    public function enabled(string $provider, string $purpose = 'ONLINE_CHECKOUT'): bool
    {
        if (strtolower($provider) === 'opay') {
            return filter_var(env('PAYMENT_GATEWAY_OPAY_ENABLED', true), FILTER_VALIDATE_BOOLEAN);
        }
        return strtolower($provider) === '9psb'
            && filter_var(env('PAYMENT_GATEWAY_9PSB_ENABLED', false), FILTER_VALIDATE_BOOLEAN);
    }
}
