<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\CustomerDetail;
use App\Models\CustomerSupport;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\ProductBidding;
use App\Models\ProductCategory;
use App\Models\ProductReview;
use App\Models\ProductSubCategory;
use App\Models\Review;
use App\Models\Transaction;
use App\Models\User;
use Database\Factories\UserFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(5)->create();
        // ProductCategory::factory(5)->create()->each(function (ProductCategory $productCategory) {
        //     ProductSubCategory::factory(4)->create([
        //         'product_category_id' => $productCategory->id
        //     ]);
        // });
        // Product::factory()->count(10)->create()->each(function ($product) {
        //     // Create random biddings for each product
        //     ProductBidding::factory()->count(2)->create([
        //         'product_id' => $product->id
        //     ]);

        //     // Create random reviews for each product
        //     ProductReview::factory()->count(3)->create([
        //         'product_id' => $product->id
        //     ]);
        // });

        // Transaction::factory()->count(15)->create();
//        Order::factory()->count(12)->create();
//        OrderProduct::factory()->count(17)->create();
        // Coupon::factory()->count(5)->create();
        // Review::factory()->count(15)->create();
        // CustomerDetail::factory()->count(15)->create();
//        CustomerSupport::factory()->count(15)->withMessages(8)->create();

        $this->call(ProductCategorySeeder::class);
        $this->call(UserSeeder::class);
        $this->call(SiteComponentSeeder::class);

    }
}
