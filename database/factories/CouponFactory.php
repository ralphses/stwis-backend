<?php

namespace Database\Factories;

use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => strtoupper($this->faker->word),
            'reference' => Str::uuid()->toString(),
            'rate' => $this->faker->numberBetween(1, 30),
            'available_slots' => $this->faker->numberBetween(1, 87),
            'status' => $this->faker->randomElement(
                array(
                    Utils::STATUS_CREATED,
                    Utils::STATUS_CANCELED,
                    Utils::STATUS_ACTIVE
                )
            )
        ];
    }
}
