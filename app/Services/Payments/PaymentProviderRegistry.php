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
        $channel = match (strtolower($provider)) {
            'opay' => 'opay',
            '9psb' => 'nine_psb',
            default => null,
        };

        return $channel !== null
            && app(\App\Services\GeneralSettingsService::class)->isPaymentChannelEnabled($channel);
    }
}
