<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // You can check for authorization here if necessary
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'state' => 'required|string',
            'lga' => 'required|string',
            'landmark' => 'required|string|max:255',
            'phone' => 'required|string|min:10|max:15',
            'additionalInfo' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get the custom messages for validation errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Full Name is required.',
            'address.required' => 'Address 1 is required.',
            'state.required' => 'State selection is required.',
            'lga.required' => 'Local Government Area is required.',
            'landmark.required' => 'Landmark/Bus Stop is required.',
            'phone.required' => 'Phone number is required.',
            'phone.min' => 'Phone number should be at least 10 digits.',
            'phone.max' => 'Phone number should not exceed 15 digits.',
            'additionalInfo.max' => 'Additional Information should not exceed 500 characters.',
        ];
    }
}
