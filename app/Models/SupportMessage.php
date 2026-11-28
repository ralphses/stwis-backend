<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use PHPUnit\Framework\Attributes\Ticket;

class SupportMessage extends Model
{
    /** @use HasFactory<\Database\Factories\SupportMessageFactory> */
    use HasFactory;

    protected $fillable = [
        'message',
        'sender_id',
        'reference',
        'status',
        'image',
        'ticket_id',
    ];

    public function ticket() : BelongsTo {
        return $this->belongsTo(CustomerSupport::class, 'ticket_id');
    }

    public function sender() : BelongsTo {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
