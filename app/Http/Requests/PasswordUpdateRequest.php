<?php

namespace App\Http\Requests;

use App\Utils\Utils;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PasswordUpdateRequest extends FormRequest
{
    public function authorize(): true
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed|different:current_password',
            'new_password_confirmation' => 'required|string|min:8',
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
