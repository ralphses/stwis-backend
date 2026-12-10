<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeneralSettingsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StorefrontSettingsApiController extends Controller
{
    public function __construct(private GeneralSettingsService $settingsService)
    {
    }

    public function whatsappConfig(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'enabled' => (bool) $this->settingsService->getWhatsappOrderNumber(),
                'phone' => $this->settingsService->getWhatsappOrderNumber(),
            ],
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'whatsapp_order_number' => 'required|string|max:30',
        ]);

        try {
            $number = $this->settingsService->saveWhatsappOrderNumber($validated['whatsapp_order_number']);

            return response()->json([
                'success' => true,
                'message' => 'WhatsApp order number saved successfully.',
                'data' => ['whatsapp_order_number' => $number],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
