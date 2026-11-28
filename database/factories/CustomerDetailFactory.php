<?php

namespace Database\Factories;

use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomerDetail>
 */
class CustomerDetailFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::query()
                ->where('role', Utils::USER_ROLE_CUSTOMER)
                ->inRandomOrder()
                ->first()->id,
            'shipping_address' => $this->faker->address(),
            'shipping_city' => $this->faker->city(),
            'shipping_state' => $this->faker->word(),
            'contact_phone' => $this->faker->phoneNumber(),
        ];
    }
}
