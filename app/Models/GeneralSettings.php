<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSettings extends Model
{
    protected $fillable = [
        'whatsapp_order_number',
        'whatsapp_support_number',
        'opay_enabled',
        'nine_psb_enabled',
        'on_delivery_enabled',
        'whatsapp_enabled',
        'google_login_enabled',
        'facebook_login_enabled',
    ];

    protected $casts = [
        'opay_enabled' => 'boolean',
        'nine_psb_enabled' => 'boolean',
        'on_delivery_enabled' => 'boolean',
        'whatsapp_enabled' => 'boolean',
        'google_login_enabled' => 'boolean',
        'facebook_login_enabled' => 'boolean',
    ];
}
