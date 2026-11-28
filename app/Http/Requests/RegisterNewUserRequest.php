<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class RegisterNewUserRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users,email', 'required_without:phone'],
            'phone' => ['nullable', 'string', 'max:15', 'unique:users,phone', 'required_without:email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            // Error messages for 'name'
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a valid string.',
            'name.max' => 'The name must not exceed 255 characters.',

            // Error messages for 'email'
            'email.nullable' => 'The email field is optional.',
            'email.string' => 'The email must be a valid string.',
            'email.email' => 'The email address must be a valid email format.',
            'email.max' => 'The email must not exceed 255 characters.',
            'email.unique' => 'The email address has already been taken.',
            'email.required_without' => 'Please provide either an email address or a phone number.',

            // Error messages for 'phone'
            'phone.nullable' => 'The phone field is optional.',
            'phone.string' => 'The phone number must be a valid string.',
            'phone.max' => 'The phone number must not exceed 15 characters.',
            'phone.unique' => 'The phone number has already been taken.',
            'phone.required_without' => 'Please provide either a phone number or an email address.',

            // Error messages for 'password'
            'password.required' => 'The password field is required.',
            'password.confirmed' => 'The password confirmation does not match.',
        ];
    }
}
