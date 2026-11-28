<?php

namespace App\Http\Requests;

use App\Utils\Utils;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerSupportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', Rule::in(Utils::ALL_SUPPORT_DEPARTMENTS)], // Update with actual departments if available
            'priority' => ['required', 'string', Rule::in(Utils::ALL_PRIORITIES)],   // Update with actual priorities if available
            'message' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'file', 'mimes:jpeg,jpg,png', 'max:2048'],
        ];
    }

    /**
     * Custom messages for validation errors.
     */
    public function messages(): array
    {
        return [
            'subject.required' => 'Subject is required.',
            'department.required' => 'Department is required.',
            'priority.required' => 'Priority is required.',
            'message.required' => 'Message is required.',
            'attachment.mimes' => 'Only JPEG and PNG files are allowed.',
            'attachment.max' => 'Attachment size must not exceed 2MB.',
        ];
    }
}
