<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use App\Utils\Utils;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Nette\Utils\Random;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $itemPrice = $this->faker->randomFloat(2, 10, 10000);
        $deliveryPrice = $this->faker->randomFloat(2, 10, 10000);
        $total = $itemPrice + $deliveryPrice;
        return [
            'user_id' => function () {
                return User::factory()->create()->id;
            },

            'processed_by' => function () {
                return User::factory()->create([
                    'role' => Utils::USER_ROLE_ADMIN
                ])->id;
            },
            'transaction_id' => function () {
                return Transaction::factory()->create()->id;
            },
            'order_type' => $this->faker->randomElement([
                Utils::REPAIR,
                Utils::PURCHASE
            ]),
            'total_price' => $total,
            'reference' => Str::uuid()->toString(),
            'description' => $this->faker->sentence(20),
            'total_delivery_cost' => $deliveryPrice,
            'order_no' => now()->timestamp . Random::generate(4, '0-9'),
            'order_status' => $this->faker->randomElement([
                Utils::STATUS_COMPLETED,
                Utils::STATUS_CANCELED,
                Utils::STATUS_CREATED,
                Utils::STATUS_PENDING,
                Utils::STATUS_DELIVERED
            ]),
            'order_source' => $this->faker->randomElement([
                Utils::ORDER_SOURCE_WEB,
                Utils::ORDER_SOURCE_WHATSAPP
            ]),
            'payment_status' => $this->faker->randomElement([
                Utils::PAYMENT_STATUS_PAID,
                Utils::PAYMENT_STATUS_UNPAID
            ]),
            'shipping_address' => $this->faker->address,
            'delivery_method' => $this->faker->randomElement([
                Utils::ORDER_DELIVERY_METHOD_COURIER,
                Utils::ORDER_DELIVERY_METHOD_PICKUP
            ]),
        ];
    }
}
