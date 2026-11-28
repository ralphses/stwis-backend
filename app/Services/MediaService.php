<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Cloudinary\Configuration\Configuration;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function saveImage($base64ImageData, $uniqueCode)
    {
        $localPath = $this->saveImageLocally($base64ImageData, $uniqueCode);
        try {
            // Upload the base64 image data to Cloudinary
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

            if ($response->headers['Status'][0] == "200 OK") {
                Storage::delete($localPath);
            }
            return json_decode(json_encode($response))->url;

        } catch (Exception $e) {
            Log::error($e->getMessage());
            return  $localPath;
        }
    }

    private function saveImageLocally($base64ImageData, $uniqueCode): string
    {
        // Extract the file extension (assuming it's a jpeg image)
        $extension = 'jpg';

        // Generate a unique filename
        $filename = 'image_' . $uniqueCode . '.' . $extension;

        // Save the image to the storage disk (you can use the 'public' disk or configure your own disk)
        Storage::disk('public')->put($filename, base64_decode(str_replace("data:image/jpeg;base64,", "", $base64ImageData)));

        // Return the path or URL to the saved image
        // Change this according to your storage configuration

        return storage_path('app/public/') . $filename;
    }

}
