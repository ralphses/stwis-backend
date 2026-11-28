<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => Str::uuid(), // Generates a unique identifier
            'comment' => $this->faker->sentence(15), // Random 10-word sentence
            'name' => $this->faker->name(), // Random name
            'email' => $this->faker->unique()->safeEmail() // Unique and safe email
        ];
    }
}
