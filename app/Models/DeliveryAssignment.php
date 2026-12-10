<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryAssignment extends Model
{
    protected $fillable = [
        'order_id', 'delivery_person_name', 'delivery_person_phone', 'token_hash', 'token_ciphertext',
        'token_expires_at', 'status', 'assigned_by', 'assigned_at', 'started_at',
        'completed_at', 'revoked_at', 'otp_hash', 'otp_expires_at', 'otp_attempts',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'assigned_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'revoked_at' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function events(): HasMany
    {
        return $this->hasMany(DeliveryEvent::class);
    }
}
