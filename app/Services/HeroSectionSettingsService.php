<?php

namespace App\Services;

use App\Models\HeroSectionSetting;
use App\Utils\Utils;
use Exception;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class HeroSectionSettingsService
{
    protected MediaService $mediaService;

    public function __construct(MediaService $mediaService) {
        $this->mediaService = $mediaService;
    }

    public function createMajorHeroSection(array $data, string $type): array
    {
        try {
            if ($type === Utils::HERO_SECTION_MAJOR) {
                if ($this->checkImageRequired() && !$this->validateImage($data['image'] ?? null, $type)) {
                    return [false, 'Image is required for this section and must have dimensions of 1048x584 pixels'];
                }

                $this->createHeroSection($data);
            }
            elseif (in_array($type, [Utils::HERO_SECTION_MINOR_ONE, Utils::HERO_SECTION_MINOR_TWO])) {
                if (!empty($data['image']) && $this->hasUnacceptedDimension($data['image'], $type)) {
                    return [false, 'Image must have dimensions of 327x211 pixels'];
                }
                $this->updateMinorHeroSection($data, $type);
            }
            else {
                return [false, 'Invalid request type'];
            }

            return [true, 'Hero Section settings have been created'];
        } catch (Exception $exception) {
            Log::error("Error in createMajorHeroSection: " . $exception->getMessage());
            return [false, 'An error occurred while creating Hero Section settings'];
        }
    }

    protected function createHeroSection(array $data): void
    {
        $attributes = $this->buildAttributes($data);
        HeroSectionSetting::query()->create($attributes);
    }

    protected function updateMinorHeroSection(array $data, string $type): void
    {
        $attributes = $this->buildAttributes($data, $type);
        HeroSectionSetting::query()->updateOrCreate(['type' => $type], $attributes);
    }

    protected function checkImageRequired(): bool
    {
        return $this->getSectionLastPosition() >= 3;
    }

    protected function validateImage(?string $imagePath, string $type): bool
    {
        if (empty($imagePath) || !$this->isImageFileValid($imagePath)) {
            return false;
        }
        return !$this->hasUnacceptedDimension($imagePath, $type);
    }

    protected function resolveImage(array $data): ?string
    {
        try {
            if (empty($data['image'])) {
                throw new InvalidArgumentException('Image data is missing.');
            }

            $imagePath = $data['image'];
            if (!file_exists($imagePath)) {
                throw new FileNotFoundException("File not found at path: $imagePath");
            }

            $imageContent = file_get_contents($imagePath);
            if ($imageContent === false) {
                throw new RuntimeException("Failed to read file content at path: $imagePath");
            }

            $encodedImage = base64_encode($imageContent);
            $uniqueFilePath = '/heroes/' . uniqid('heroes_');

            return $this->mediaService->saveImage($encodedImage, $uniqueFilePath);

        } catch (FileNotFoundException | InvalidArgumentException | RuntimeException $exception) {
            Log::error("Image processing error: " . $exception->getMessage(), [
                'data' => $data,
                'path' => $data['image'] ?? 'N/A',
            ]);
            return null;

        } catch (Exception $exception) {
            Log::error("Unexpected error in resolveImage: " . $exception->getMessage());
            return null;
        }
    }

    protected function getSectionLastPosition(string $type = Utils::HERO_SECTION_MAJOR): int
    {
        return HeroSectionSetting::query()->where('type', 'LIKE', $type . "%")->count();
    }

    protected function hasUnacceptedDimension(string $imagePath, string $type): bool
    {
        list($requiredWidth, $requiredHeight) = Utils::getImageRequiredDimension($type);
        [$width, $height] = getimagesize($imagePath);
        return $width !== $requiredWidth || $height !== $requiredHeight;
    }

    protected function determineHeroType(): string
    {
        $sectionLastPosition = $this->getSectionLastPosition();
        return $sectionLastPosition === 0 ? Utils::HERO_SECTION_MAJOR_ONE : Utils::HERO_SECTION_POSITIONS[++$sectionLastPosition] ?? Utils::HERO_SECTION_MAJOR_OTHERS;
    }

    protected function isImageFileValid(string $imagePath): bool
    {
        return file_exists($imagePath) && is_file($imagePath);
    }

    public function getAll(): Collection
    {
        return HeroSectionSetting::query()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * @param array $data
     * @param string $type
     * @return array
     */
    public function buildAttributes(array $data, string $type = Utils::HERO_SECTION_MAJOR): array
    {
        $heroType = $this->getHeroType($type);

        $attributes = [
            'small_heading' => $data['small_heading'],
            'primary_heading' => $data['primary_heading'],
            'shop_now_link' => $data['shop_now'],
            'description' => $data['description'],
            'bg_color' => $data['bg_color'],
            'reference' => Str::uuid()->toString(),
            'type' => $heroType,
            'image' => $this->resolveImage($data) ?? Utils::getImage($heroType),
        ];

        // Add secondary heading if it exists
        $attributes['secondary_heading'] = $data['secondary_heading'] ?? null;

        return $attributes;
    }

    private function getHeroType(string $type): string
    {
        return in_array($type, [Utils::HERO_SECTION_MINOR_ONE, Utils::HERO_SECTION_MINOR_TWO])
            ? $type
            : $this->determineHeroType();
    }
}
