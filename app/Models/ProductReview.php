<?php

namespace App\Models;

use App\Dtos\ProductReviewDto;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'rating',
        'comment',
        'name',
        'email',
        'product_id'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function dto() {
        return new ProductReviewDto(
            $this->reference,
            $this->rating,
            $this->comment,
            $this->name,
            $this->email,
            $this->product->dto()
        );
    }

}
