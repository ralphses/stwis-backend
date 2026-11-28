<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => $this->faker->uuid(),
            'user_id' => User::factory()->create()->id,
            'type' => $this->faker->randomElement(array(
                Utils::TRANSACTION_TYPE_PURCHASE,
                Utils::TRANSACTION_TYPE_DEPOSIT)
            ),
            'amount' => $this->faker->numberBetween(200, 500000),
            'description' => $this->faker->sentence(30),
            'status' => $this->faker->randomElement(array(
                Utils::STATUS_CREATED,
                Utils::STATUS_COMPLETED,
                Utils::STATUS_PENDING,
                Utils::STATUS_CANCELED,
            )),
            'payment_method' => $this->faker->randomElement(array(
                Utils::PAYMENT_METHOD_ONLINE_TRANSFER,
                Utils::PAYMENT_METHOD_ONLINE,
                Utils::PAYMENT_METHOD_BANK_TRANSFER,
                Utils::PAYMENT_METHOD_ON_DELIVERY)
            ),
            'fee' => $this->faker->numberBetween(0, 500)
        ];
    }
}
