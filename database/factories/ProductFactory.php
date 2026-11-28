<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category = ProductCategory::query()->inRandomOrder()->first();

        return [
            'reference' => Str::uuid()->toString(),
            'title' => $this->faker->words(3, true),
            'model' => $this->faker->word(),
            'brand' => $this->faker->word(),
            'user_id' => User::query()->inRandomOrder()->first()->id,
            "category_id" => $category->id,
            "product_sub_category_id" => $category->subCategories()->inRandomOrder()->first()->id,
            'code' => strtoupper($this->faker->bothify('##??##')),
            'active' => $this->faker->boolean(90), // 90% chance to be active
            'current_rating' => $this->faker->randomFloat(1, 0, 5),
            'description' => $this->faker->sentence(15),
            'quantity' => $this->faker->numberBetween(1, 100),
            'views' => $this->faker->numberBetween(1, 1000),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'minimum_bidding' => $this->faker->randomFloat(2, 0, 50),
            'bidding' => $this->faker->boolean(30), // 30% chance to have bidding enabled
            'bidding_active' => $this->faker->boolean(70),
            'state' => $this->faker->state,
            'featured' => $this->faker->boolean(10), // 10% chance to be featured
            'free_delivery_all' => $this->faker->boolean(20),
            'main_image_url' => '/assets/guest/imgs/page/product/img-gallery-1.jpg',
            'colors' => $this->faker->randomElements(['red', 'blue', 'green', 'yellow', 'black'], 2),
            'free_delivery_states' => $this->faker->randomElements([$this->faker->state, $this->faker->state], 2),
            'other_images' => ['/assets/guest/imgs/page/product/img-gallery-1.jpg'],
            'specifications' => [
                'weight' => $this->faker->randomFloat(2, 0.5, 5) . ' kg',
                'dimensions' => $this->faker->randomElement(['10x10x10 cm', '20x20x20 cm', '30x30x30 cm']),
                'material' => $this->faker->randomElement(['plastic', 'metal', 'wood']),
                'warranty' => $this->faker->randomElement(['1 year', '2 years', '6 months']),
            ],
            'features' => $this->faker->randomElements([
                'Waterproof',
                'Shock-resistant',
                'Bluetooth-enabled',
                'Energy-efficient',
                'Portable',
                'Lightweight',
            ], $this->faker->numberBetween(1, 3)), // At least one feature
            'created_at' => now(),
            'updated_at' => now(),
        ];

    }
}
