<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'user_id',
        'processed_by',
        'transaction_id',
        'order_no',
        'description',
        'order_type',
        'order_source',
        'total_price',
        'total_delivery_cost',
        'order_status',
        'payment_status',
        'stock_deducted',
        'payment_method',
        'payment_gateway',
        'delivery_status',
        'estimated_delivery_date',
        'delivered_at',
        'amount_due',
        'amount_collected',
        'delivery_payment_method',
        'delivery_payment_gateway',
        'delivery_payment_reference',
        'delivery_failure_reason',
        'shipping_address',
        'delivery_method',
        'coupon_applied',
    ];

    protected $casts = [
        'stock_deducted' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function orderProducts(): HasMany
    {
        return $this->hasMany(OrderProduct::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function shipping(): HasOne
    {
        return $this->hasOne(OrderShipping::class);
    }

    public function deliveryAssignments(): HasMany
    {
        return $this->hasMany(DeliveryAssignment::class);
    }

    public function deliveryEvents(): HasMany
    {
        return $this->hasMany(DeliveryEvent::class);
    }

    public function paymentAttempts(): HasMany
    {
        return $this->hasMany(PaymentAttempt::class);
    }
}
