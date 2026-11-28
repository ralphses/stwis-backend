<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSectionSetting extends Model
{
    protected $fillable = [
        'small_heading',
        'primary_heading',
        'secondary_heading',
        'shop_now_link',
        'bg_color',
        'description',
        'image',
        'type',
        'reference',
    ];
}
