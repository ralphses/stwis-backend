<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProductCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:50',
            'description' => 'required|string|max:200',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'subcategories' => 'nullable|array',
            'subcategories.reference' => 'nullable|array',
            'subcategories.name' => 'nullable|array',
            'subcategories.description' => 'nullable|array',
            'subcategories.reference.*' => 'nullable|uuid',
            'subcategories.name.*' => 'required_with:subcategories.description.*|string|max:50',
            'subcategories.description.*' => 'required_with:subcategories.name.*|string|max:200',
        ];
    }

    /**
     * Custom messages for validation errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The category name is required.',
            'name.string' => 'The category name must be a string.',
            'name.max' => 'The category name may not be greater than 50 characters.',
            'description.required' => 'The category description is required.',
            'description.string' => 'The category description must be a string.',
            'description.max' => 'The category description may not be greater than 200 characters.',
            'image.image' => 'The image must be a valid image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'image.max' => 'The image may not be greater than 2MB.',
            'subcategories.reference.*.uuid' => 'Each subcategory reference must be a valid UUID.',
            'subcategories.name.*.required_with' => 'The subcategory name is required when a description is provided.',
            'subcategories.name.*.string' => 'The subcategory name must be a string.',
            'subcategories.name.*.max' => 'The subcategory name may not be greater than 50 characters.',
            'subcategories.description.*.required_with' => 'The subcategory description is required when a name is provided.',
            'subcategories.description.*.string' => 'The subcategory description must be a string.',
            'subcategories.description.*.max' => 'The subcategory description may not be greater than 200 characters.',
        ];
    }

}
