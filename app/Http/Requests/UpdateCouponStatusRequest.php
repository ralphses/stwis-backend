<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCouponStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust this as needed
    }

    public function rules(): array
    {
        return [
            'status' => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status is required.',
            'status.boolean' => 'Status must be a valid boolean value (0 or 1).',
        ];
    }
}

