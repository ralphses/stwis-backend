<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Exception;
use InvalidArgumentException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function saveImage($base64ImageData, $uniqueCode): string
    {
        [$localPath, $publicUrl, $diskPath] = $this->saveImageLocally($base64ImageData, $uniqueCode);

        try {
            // Cloudinary is optional. When configured, use its HTTPS URL.
            if (!env('CLOUDINARY_CLOUD_NAME') || !env('CLOUDINARY_API_KEY') || !env('CLOUDINARY_API_SECRET')) {
                return $publicUrl;
            }

            $config = Configuration::instance([
                'cloud' => [
                    'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                    'api_key' => env('CLOUDINARY_API_KEY'),
                    'api_secret' => env('CLOUDINARY_API_SECRET')
                ],
                'url' => [
                    'secure' => true
                ]
            ]);
            $cloudinary = new Cloudinary($config);
            $response = $cloudinary->uploadApi()->upload($localPath);

            $responseData = json_decode(json_encode($response), true);
            $cloudinaryUrl = $responseData['secure_url'] ?? $responseData['url'] ?? null;

            if ($cloudinaryUrl) {
                Storage::disk('public')->delete($diskPath);
                return $cloudinaryUrl;
            }

            Log::warning('Cloudinary upload returned no URL; using local public storage.', [
                'unique_code' => $uniqueCode,
            ]);
        } catch (Exception $e) {
            Log::warning('Cloudinary upload failed; using local public storage.', [
                'unique_code' => $uniqueCode,
                'error' => $e->getMessage(),
            ]);
        }

        // Never save an absolute server filesystem path in the database.
        return $publicUrl;
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private function saveImageLocally($base64ImageData, $uniqueCode): array
    {
        if (!is_string($base64ImageData) || trim($base64ImageData) === '') {
            throw new InvalidArgumentException('Image data is empty.');
        }

        $extension = 'jpg';
        $encoded = trim($base64ImageData);

        if (preg_match('/^data:image\/([a-zA-Z0-9.+-]+);base64,/', $encoded, $matches)) {
            $extension = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
            $encoded = substr($encoded, strpos($encoded, ',') + 1);
        }

        $binary = base64_decode($encoded, true);
        if ($binary === false) {
            throw new InvalidArgumentException('Invalid base64 image data.');
        }

        $safeCode = trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', $uniqueCode), '-');
        $diskPath = 'products/image_' . ($safeCode ?: Str::random(12)) . '.' . $extension;

        Storage::disk('public')->put($diskPath, $binary);

        return [
            storage_path('app/public/' . $diskPath),
            Storage::disk('public')->url($diskPath),
            $diskPath,
        ];
    }

}
