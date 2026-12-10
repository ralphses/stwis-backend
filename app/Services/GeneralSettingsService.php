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
}
