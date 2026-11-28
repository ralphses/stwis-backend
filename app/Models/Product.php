<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Map other_images array to unified images format for frontend compatibility.
     */
    public function getImagesAttribute(): array
    {
        $list = [];
        $others = $this->other_images;
        if (!empty($others) && is_array($others)) {
            foreach ($others as $index => $img) {
                $url = is_array($img) ? ($img['image_url'] ?? '') : (is_string($img) ? $img : '');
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
