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
                'enabled' => $this->settingsService->isPaymentChannelEnabled('whatsapp'),
                'phone' => $this->settingsService->getWhatsappOrderNumber(),
                'channels' => $this->settingsService->getPaymentChannels(),
            ],
        ]);
    }

    public function supportContact(): JsonResponse
    {
        $number = $this->settingsService->getWhatsappSupportNumber();

        return response()->json([
            'success' => true,
            'data' => [
                'email' => config('services.support.email', 'support@stwis.com'),
                'whatsapp' => [
                    'enabled' => (bool) $number,
                    'number' => $number,
                ],
            ],
        ]);
    }

    public function supportSettings(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'whatsapp_support_number' => $this->settingsService->getWhatsappSupportNumber(),
            ],
        ]);
    }

    public function updateSupportSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'whatsapp_support_number' => 'nullable|string|max:30',
        ]);

        try {
            $number = $this->settingsService->saveWhatsappSupportNumber($validated['whatsapp_support_number'] ?? null);

            return response()->json([
                'success' => true,
                'message' => 'WhatsApp support number saved successfully.',
                'data' => ['whatsapp_support_number' => $number],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'whatsapp_order_number' => 'nullable|string|max:30',
            'payment_channels' => 'required|array',
            'payment_channels.opay' => 'required|boolean',
            'payment_channels.nine_psb' => 'required|boolean',
            'payment_channels.on_delivery' => 'required|boolean',
            'payment_channels.whatsapp' => 'required|boolean',
        ]);

        try {
            $number = $this->settingsService->getWhatsappOrderNumber();
            if (!empty($validated['whatsapp_order_number'])) {
                $number = $this->settingsService->saveWhatsappOrderNumber($validated['whatsapp_order_number']);
            }
            if ($validated['payment_channels']['whatsapp'] && !$number) {
                return response()->json([
                    'success' => false,
                    'message' => 'A valid WhatsApp order number is required before enabling WhatsApp checkout.',
                ], 422);
            }
            $channels = $this->settingsService->savePaymentChannels($validated['payment_channels']);

            return response()->json([
                'success' => true,
                'message' => 'WhatsApp order number saved successfully.',
                'data' => [
                    'whatsapp_order_number' => $number,
                    'channels' => $channels,
                ],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function socialProviders(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => ['providers' => $this->settingsService->getSocialProviderConfiguration()],
        ]);
    }

    public function updateSocialProviders(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'google' => 'required|boolean',
            'facebook' => 'required|boolean',
        ]);

        try {
            return response()->json([
                'success' => true,
                'message' => 'Social login settings saved successfully.',
                'data' => ['providers' => $this->settingsService->saveSocialProviders($validated)],
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
