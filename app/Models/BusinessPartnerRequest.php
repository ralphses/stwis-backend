<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessPartnerRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_address',
        'contact_name',
        'email',
        'phone',
        'description',
        'status',
        'reference'
    ];

    public function productCategories()
    {
        return $this->belongsToMany(ProductCategory::class, 'business_partner_request_category');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
