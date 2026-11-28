<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Utils\Utils;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = ProductCategory::query()->create([
            'reference' => Str::uuid()->toString(),
            'name' => 'Others',
            'status' => Utils::STATUS_ACTIVE,
            'description' => "A general product category",
        ]);

        ProductSubCategory::query()->create([
            'reference' => Str::uuid()->toString(),
            'product_category_id' => $category->id,
            'status' => Utils::STATUS_ACTIVE,
            'name' => "Others",
            'description' => "A general product sub category",
        ]);
    }
}
