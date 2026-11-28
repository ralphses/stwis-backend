<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();
            $table->string('reference')->unique()->index('idx_reference');
            $table->string('title');
            $table->string('brand');
            $table->string('model');
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('product_sub_category_id')->constrained('product_sub_categories')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('category_id')->constrained('product_categories');
            $table->string('code');
            $table->boolean('active')->default(true);
            $table->decimal('current_rating', 2, 1)->default(0.0);
            $table->string('description', 500);
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('views')->default(0);
            $table->decimal('price', 10);
            $table->decimal('minimum_bidding', 10)->default(0.0);
            $table->boolean('bidding')->default(false);
            $table->boolean('bidding_active')->default(true);
            $table->string('state');
            $table->boolean('featured')->default(false);
            $table->boolean('free_delivery_all')->default(false);
            $table->string('main_image_url');
            $table->json('colors');
            $table->json('features');
            $table->json('free_delivery_states');
            $table->json('other_images')->nullable();
            $table->json('specifications')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
