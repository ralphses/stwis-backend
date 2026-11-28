<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBidding extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'amount',
        'product_bidder_id',
        'product_id'
    ];

    public function bidder(): BelongsTo
    {
        return $this->belongsTo(ProductBidder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
