<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductBidder;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductBidding>
 */
class ProductBiddingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory()->create()->id,
            'product_bidder_id' => ProductBidder::factory()->create()->id, // Assuming you have a User model
            'reference' => Str::uuid()->toString(), // Unique reference for bidding
            'amount' => rand(10, 500), // Random amount for bidding
        ];
    }
}
