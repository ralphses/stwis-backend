<?php

namespace App\Http\Requests;

use App\Utils\Utils;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user()->id,
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
            'notification_channel' => 'required|in:Email,SMS',
            'two_factor_enabled' => 'required|boolean',
            'two_factor_channel' => 'required_if:two_factor_enabled,1|in:Email,SMS',
            'category' => [
                'required',
                'string',
                Rule::in([
                    Utils::NOTIFICATION_CATEGORY_ACCOUNT_UPDATE,
                    Utils::NOTIFICATION_CATEGORY_PASSWORD_UPDATE,
                ]),
            ],
        ];
    }
}
