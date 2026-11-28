<?php

namespace App\Services;

use App\Models\NotificationRequest;
use App\Utils\Utils;
use Illuminate\Support\Facades\Log;

class NotificationRequestService
{

    public function storeNotificationData(array $data, string $channel, $category) : NotificationRequest
    {
        list($hashedValue, $hashedData) = $this->hashValues($channel, $data);

        NotificationRequest::query()
            ->where('user_id', auth()->user()->id)
            ->where('category', $category)
            ->delete();

        return NotificationRequest::query()->create([
            'user_id' => auth()->user()->id,
            'data' => $hashedData,
            'hash' => $hashedValue,
            'used' => false,
            'category' => $category,
            'channel' => $channel,
        ]);

    }

    /**
     * @param string $channel
     * @param array $data
     * @return array
     */
    public function hashValues(string $channel, array $data): array
    {
        $encryptionService = new EncryptionService();

        $rawValue = $data["value"];

        $hashedValue = ($channel === Utils::NOTIFICATION_CHANNEL_EMAIL) ?
            $rawValue :
            $encryptionService->encrypt(['otp' => $rawValue]);

        Log::info("Value to be encrypted : " . $hashedValue);

        $hashedData = $encryptionService->encrypt(['value' => $data]);

        return array($hashedValue, $hashedData);
    }
}
