<?php

namespace App\Services;

use App\Models\GeneralSettings;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class GeneralSettingsService
{
    protected HeroSectionSettingsService $heroSectionSettingsService;

    public function __construct(HeroSectionSettingsService $heroSectionSettingsService) {
        $this->heroSectionSettingsService = $heroSectionSettingsService;
    }

    public function getHeroSections(): \Illuminate\Support\Collection
    {
        $sections = $this->heroSectionSettingsService->getAll();

        $all = $sections->filter(fn($section) =>  Str::startsWith($section->type, Utils::HERO_SECTION_MAJOR));
        $minor1 = $sections->filter(fn($section) => Str::startsWith($section->type, Utils::HERO_SECTION_MINOR_ONE))->first();
        $minor2 = $sections->filter(fn($section) => Str::startsWith($section->type, Utils::HERO_SECTION_MINOR_TWO))->first();

        return collect([$all, $minor1, $minor2]);
    }

    public function getWhatsappOrderNumber(): ?string
    {
        $stored = GeneralSettings::query()->first()?->whatsapp_order_number;
        return $this->normalizeWhatsappNumber($stored ?: (string) config('services.whatsapp.order_number', env('WHATSAPP_ORDER_NUMBER', '')));
    }

    public function getWhatsappSupportNumber(): ?string
    {
        $stored = GeneralSettings::query()->first()?->whatsapp_support_number;
        return $this->normalizeWhatsappNumber($stored);
    }

    public function saveWhatsappSupportNumber(?string $number): ?string
    {
        $normalized = $this->normalizeWhatsappNumber($number);
        if (filled($number) && !$normalized) {
            throw new \InvalidArgumentException('Enter a valid Nigerian WhatsApp number, for example +234 803 771 9922.');
        }

        $settings = GeneralSettings::query()->first() ?? new GeneralSettings();
        $settings->whatsapp_support_number = $normalized;
        $settings->save();

        return $normalized;
    }

    public function getPaymentChannels(): array
    {
        $settings = GeneralSettings::query()->first();

        return [
            'opay' => $settings?->opay_enabled ?? true,
            'nine_psb' => $settings?->nine_psb_enabled ?? false,
            'on_delivery' => $settings?->on_delivery_enabled ?? true,
            'whatsapp' => ($settings?->whatsapp_enabled ?? true) && (bool) $this->getWhatsappOrderNumber(),
        ];
    }

    public function isPaymentChannelEnabled(string $channel): bool
    {
        return (bool) ($this->getPaymentChannels()[$channel] ?? false);
    }

    public function savePaymentChannels(array $channels): array
    {
        $settings = GeneralSettings::query()->first() ?? new GeneralSettings();
        $settings->fill([
            'opay_enabled' => (bool) ($channels['opay'] ?? false),
            'nine_psb_enabled' => (bool) ($channels['nine_psb'] ?? false),
            'on_delivery_enabled' => (bool) ($channels['on_delivery'] ?? false),
            'whatsapp_enabled' => (bool) ($channels['whatsapp'] ?? false),
        ]);
        $settings->save();

        return $this->getPaymentChannels();
    }

    public function saveWhatsappOrderNumber(string $number): string
    {
        $normalized = $this->normalizeWhatsappNumber($number);
        if (!$normalized) {
            throw new \InvalidArgumentException('Enter a valid Nigerian WhatsApp number, for example +234 803 771 9922.');
        }

        $settings = GeneralSettings::query()->first() ?? new GeneralSettings();
        $settings->whatsapp_order_number = $normalized;
        $settings->save();

        return $normalized;
    }

    public function normalizeWhatsappNumber(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number) ?: '';
        if (str_starts_with($digits, '0')) {
            $digits = '234' . substr($digits, 1);
        }

        return preg_match('/^234\d{10}$/', $digits) ? $digits : null;
    }

    public function getSocialProviders(): array
    {
        $settings = GeneralSettings::query()->first();

        return [
            'google' => (bool) ($settings?->google_login_enabled ?? true) && $this->isSocialProviderConfigured('google'),
            'facebook' => (bool) ($settings?->facebook_login_enabled ?? false) && $this->isSocialProviderConfigured('facebook'),
        ];
    }

    public function getSocialProviderConfiguration(): array
    {
        return [
            'google' => [
                'enabled' => $this->getSocialProviders()['google'],
                'configured' => $this->isSocialProviderConfigured('google'),
            ],
            'facebook' => [
                'enabled' => $this->getSocialProviders()['facebook'],
                'configured' => $this->isSocialProviderConfigured('facebook'),
            ],
        ];
    }

    public function isSocialProviderEnabled(string $provider): bool
    {
        return (bool) ($this->getSocialProviders()[$provider] ?? false);
    }

    public function isSocialProviderConfigured(string $provider): bool
    {
        return match ($provider) {
            'google' => filled(config('services.google.client_id'))
                && filled(config('services.google.client_secret'))
                && filled(config('services.google.redirect')),
            'facebook' => filled(config('services.facebook.client_id'))
                && filled(config('services.facebook.client_secret'))
                && filled(config('services.facebook.redirect')),
            default => false,
        };
    }

    public function saveSocialProviders(array $providers): array
    {
        foreach (['google', 'facebook'] as $provider) {
            if (($providers[$provider] ?? false) && !$this->isSocialProviderConfigured($provider)) {
                throw new \InvalidArgumentException(ucfirst($provider) . ' login cannot be enabled until its OAuth credentials and redirect URI are configured.');
            }
        }

        $settings = GeneralSettings::query()->first() ?? new GeneralSettings();
        $settings->fill([
            'google_login_enabled' => (bool) ($providers['google'] ?? false),
            'facebook_login_enabled' => (bool) ($providers['facebook'] ?? false),
        ]);
        $settings->save();

        return $this->getSocialProviders();
    }
}
