<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductSubCategory>
 */
class ProductSubCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => Str::uuid()->toString(),
            'name' => $this->faker->name(),
            'description' => $this->faker->text(),
            'status' => $this->faker->randomElement([Utils::STATUS_ACTIVE, Utils::STATUS_CANCELED]),
            'product_category_id' => ProductCategory::factory(),
        ];
    }
}
