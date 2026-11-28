<?php

namespace App\Http\Requests;

use App\Utils\Utils;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewProductRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            "product_title" => ["required"],
            "product_description" => ["required"],
            "product_cropped_image_data" => ["required"],
            "product_price" => ["required", "integer"],
            "featured_product" => ["required", "integer", Rule::in([1, 0])],
            "product_state" => [
                "required",
                Rule::in(array_keys(Utils::ALL_PRODUCT_STATES))
            ],
            "for_bidding" => ["required", "integer", Rule::in([0, 1])],
            "product_quantity" => ["required", "integer", "min:1"],
            "minimum_bidding" => [
                Rule::requiredIf(function () {
                    return $this->for_bidding == 1;
                }),
                "numeric"
            ],
            "product_category" => ["required", Rule::exists('product_categories', 'reference')],
            "product_sub_category" => ["required", Rule::exists('product_sub_categories', 'reference')],
            "features" => ["required", "array", "min:1"],
            "features.*" => "string|max:255",
            'specification_name' => 'array',
            'specification_value' => 'array',
            'specification_name.*' => 'string|max:255',
            'specification_value.*' => 'string|max:255',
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
            "product_title.required" => "The product title is required.",
            "product_description.required" => "The product description is required.",
            "product_cropped_image_data.required" => "The product image is required.",
            "product_price.required" => "The product price is required.",
            "product_price.integer" => "The product price must be an integer.",
            "product_price.numeric" => "The product price must be a number.",
            "featured_product.required" => "The featured product field is required.",
            "featured_product.integer" => "The featured product must be an integer.",
            "featured_product.in" => "The featured product must be either 0 or 1.",
            "product_state.required" => "The product state is required.",
            "product_state.in" => "Invalid product state.",
            "for_bidding.required" => "The bidding field is required.",
            "for_bidding.integer" => "The bidding must be an integer.",
            "for_bidding.in" => "The bidding must be either 0 or 1.",
            "product_quantity.required" => "The product quantity is required.",
            "product_quantity.integer" => "The product quantity must be an integer.",
            "product_quantity.min" => "The product quantity must be at least 1.",
            "minimum_bidding.required_if" => "The minimum bidding amount is required if for bidding is selected.",
            "minimum_bidding.numeric" => "The minimum bidding amount must be a number.",
            "product_category.required" => "The product category is required.",
            "product_category.in" => "Invalid product category.",
            "features.required" => "At least one feature is required.",
            "features.array" => "The features must be an array.",
            "features.min" => "At least one feature is required.",
            "features.*.string" => "Each feature must be a string.",
            "features.*.max" => "Each feature may not be greater than :max characters.",
            'specification_name.*.string' => 'The specification name must be a string.',
            'specification_name.*.max' => 'The specification name may not be greater than :max characters.',
            'specification_value.*.string' => 'The specification value must be a string.',
            'specification_value.*.max' => 'The specification value may not be greater than :max characters.',
        ];
    }
}
