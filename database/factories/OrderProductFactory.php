<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<OrderProduct>
 */
class OrderProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => function () {
                return Product::factory()->create()->id;
            },
            'order_id' => function () {
                return Order::inRandomOrder()->first()->id;
            },
            'quantity' => $this->faker->numberBetween(1, 10),
            'reference' => Str::uuid()->toString(),
            'amount' => $this->faker->randomFloat(2, 10, 30000),
        ];
    }
}
