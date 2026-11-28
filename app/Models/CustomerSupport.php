<?php

namespace App\Models;

use Database\Factories\CustomerSupportFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerSupport extends Model
{
    /** @use HasFactory<CustomerSupportFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_no',
        'reference',
        'subject',
        'priority',
        'status',
        'department',
        'image',
        'handled_by'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class, 'ticket_id');
    }
}
