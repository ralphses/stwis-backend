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
            return $this->booleanSetting('PAYMENT_GATEWAY_OPAY_ENABLED', config('services.payment_gateways.opay_enabled', true));
        }
        return strtolower($provider) === '9psb'
            && $this->booleanSetting('PAYMENT_GATEWAY_9PSB_ENABLED', config('services.payment_gateways.nine_psb_enabled', false));
    }

    private function booleanSetting(string $key, mixed $configured): bool
    {
        $runtimeValue = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        return filter_var($runtimeValue !== false && $runtimeValue !== '' ? $runtimeValue : $configured, FILTER_VALIDATE_BOOLEAN);
    }
}
