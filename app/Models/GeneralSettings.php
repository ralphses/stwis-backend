<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSettings extends Model
{
    protected $fillable = [
        'whatsapp_order_number',
        'opay_enabled',
        'nine_psb_enabled',
        'on_delivery_enabled',
        'whatsapp_enabled',
    ];

    protected $casts = [
        'opay_enabled' => 'boolean',
        'nine_psb_enabled' => 'boolean',
        'on_delivery_enabled' => 'boolean',
        'whatsapp_enabled' => 'boolean',
    ];
}
