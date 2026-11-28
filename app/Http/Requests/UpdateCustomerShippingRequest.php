<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerShippingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true; // Ensure this is set to true if the user is authorized
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'shipping_address' => 'required|string|max:255',
            'shipping_city'    => 'required|string|max:100',
            'shipping_state'   => 'required|string|max:100',
            'contact_phone'    => 'required|string|regex:/^\+?[0-9]{10,15}$/',
        ];
    }

    /**
     * Customize the error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'shipping_address.required' => 'Shipping address is required.',
            'shipping_address.max'      => 'Shipping address may not exceed 255 characters.',
            'shipping_city.required'    => 'Shipping city is required.',
            'shipping_city.max'         => 'Shipping city may not exceed 100 characters.',
            'shipping_state.required'   => 'Shipping state is required.',
            'shipping_state.max'        => 'Shipping state may not exceed 100 characters.',
            'contact_phone.required'    => 'Contact phone is required.',
            'contact_phone.regex'       => 'Contact phone format is invalid. Use +1234567890 format.',
        ];
    }
}
