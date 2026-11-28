<?php

namespace App\Http\Controllers;

use App\Models\GeneralSettings;
use App\Services\HeroSectionSettingsService;
use App\Utils\Utils;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GeneralSettingsController extends Controller
{
    protected HeroSectionSettingsService $heroSectionSettingsService;

    public function __construct(HeroSectionSettingsService $heroSectionSettingsService) {
        $this->heroSectionSettingsService = $heroSectionSettingsService;
    }
    public function updateHero(Request $request): RedirectResponse
    {

        $type = $request->type;
        $data = $request->all();

        list($status, $message) = $this->heroSectionSettingsService->createMajorHeroSection($data, $type);
        return $status ? back()->with('success', $message) : back()->withInput()->with('error', $message);
    }
}
