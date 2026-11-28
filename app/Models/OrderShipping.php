<?php

namespace App\Models;

use Database\Factories\OrderShippingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderShipping extends Model
{
    /** @use HasFactory<OrderShippingFactory> */
    use HasFactory;

    protected $fillable = [
        'order_id',
        'name',
        'phone',
        'address',
        'address2',
        'landmark',
        'state',
        'amount',
        'lga',
        'additionalInfo'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
