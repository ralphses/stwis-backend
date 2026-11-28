<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Js;
use JsonException;

class EncryptionService
{

    /**
     * @param array $data
     * @return false|string
     */
    public function encrypt(array $data): string|false
    {
        try {
            return Crypt::encrypt(Js::encode($data));
        } catch (JsonException $exception) {
            Log::error("Error encoding data to JSON" . $exception->getMessage());
            return Crypt::encrypt(json_encode($data));
        }
    }

    public function decrypt(mixed $data, bool $json = false)
    {
        try {
            return $json ? json_decode(Crypt::decrypt($data), true) : Crypt::decrypt($data);
        } catch (Exception $exception) {
            Log::error("Error decrypting data from JSON" . $exception->getMessage());
            return false;
        }
    }

}
