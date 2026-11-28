<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerDetail extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerDetailFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'contact_phone',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
