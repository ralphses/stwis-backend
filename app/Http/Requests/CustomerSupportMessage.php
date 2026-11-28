<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerSupportMessage extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'message' => 'required|string|min:3',
            'attachment' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Please enter a message.',
            'message.min' => 'The message must be at least 3 characters.',
            'attachment.image' => 'The attachment must be an image file.',
            'attachment.mimes' => 'Only jpeg, png, jpg, and gif file types are allowed.',
            'attachment.max' => 'The attachment must not be larger than 2MB.',
        ];
    }
}
