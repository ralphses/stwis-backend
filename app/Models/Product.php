<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        "reference",
        "title",
        "views",
        "code",
        "user_id",
        "category_id",
        "brand",
        "model",
        "product_sub_category_id",
        "active",
        "current_rating",
        "description",
        "included_items",
        "features",
        "colors",
        "free_delivery_states",
        "free_delivery_all",
        "price",
        "bidding",
        "bidding_active",
        "featured",
        "state",
        "quantity",
        "main_image_url",
        "minimum_bidding",
        "other_images",
        "specifications"
    ];

    protected $casts = [
        "featured" => "boolean",
        "bidding" => "boolean",
        "bidding_active" => "boolean",
        "colors" => "array",
        "features" => "array",
        "specifications" => "array",
        "other_images" => "array",
        "free_delivery_states" => "array",
        "free_delivery_all" => "boolean",
    ];

    protected $appends = ['images'];

    /**
     * Convert legacy filesystem paths into browser-usable public URLs.
     */
    public function getMainImageUrlAttribute($value): ?string
    {
        return $this->publicImageUrl($value);
    }

    /**
     * Map other_images array to unified images format for frontend compatibility.
     */
    public function getImagesAttribute(): array
    {
        $list = [];
        $others = $this->other_images;
        if (!empty($others) && is_array($others)) {
            foreach ($others as $index => $img) {
                $url = is_array($img) ? ($img['image_url'] ?? '') : (is_string($img) ? $img : '');
                $url = $this->publicImageUrl($url);
                if (!empty($url)) {
                    $list[] = [
                        'id' => $index + 1,
                        'product_id' => $this->id,
                        'image_url' => $url,
                    ];
                }
            }
        }
        return $list;
    }

    private function publicImageUrl(?string $value): ?string
    {
        if (!$value || Str::startsWith($value, ['http://', 'https://', 'data:', '/images/', '/assets/'])) {
            return $value;
        }

        $marker = 'storage/app/public/';
        if (($position = strpos($value, $marker)) !== false) {
            return asset('storage/' . ltrim(substr($value, $position + strlen($marker)), '/'));
        }

        if (Str::startsWith($value, '/storage/')) {
            return asset(ltrim($value, '/'));
        }

        return $value;
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function biddings(): HasMany
    {
        return $this->hasMany(ProductBidding::class);
    }

   public function subCategory(): BelongsTo
   {
       return $this->belongsTo(ProductSubCategory::class, 'product_sub_category_id');
   }

   public function category(): BelongsTo
   {
       return $this->belongsTo(ProductCategory::class, 'category_id');
   }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
