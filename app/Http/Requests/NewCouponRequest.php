<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:20|unique:coupons,code',
            'rate' => 'required|integer|min:1|max:100',
            'available_slots' => 'required|integer|min:1',
            'status' => 'required|in:ACTIVE,INACTIVE',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Coupon code is required.',
            'code.unique' => 'This coupon code already exists.',
            'rate.required' => 'Discount rate is required.',
            'rate.min' => 'Discount rate must be at least 1%.',
            'rate.max' => 'Discount rate cannot exceed 100%.',
            'available_slots.required' => 'Available slots are required.',
            'status.in' => 'Status must be either ACTIVE or INACTIVE.',
        ];
    }
}
