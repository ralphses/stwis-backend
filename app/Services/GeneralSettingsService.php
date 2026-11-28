<?php

namespace App\Services;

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
}
