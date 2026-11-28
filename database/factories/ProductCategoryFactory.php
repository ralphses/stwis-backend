<?php

namespace Database\Factories;

use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductCategory>
 */
class ProductCategoryFactory extends Factory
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
            'status' => $this->faker->randomElement([Utils::STATUS_ACTIVE, Utils::STATUS_CANCELED]),
            'description' => $this->faker->text(),
        ];
    }
}
