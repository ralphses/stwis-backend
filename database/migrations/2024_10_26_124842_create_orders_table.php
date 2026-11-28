<?php

use App\Utils\Utils;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Define foreign key
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('cascade'); // Define foreign key
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade'); // Define foreign key
            $table->string('order_type');
            $table->text('description')->nullable();
            $table->string('reference')->index('reference')->unique();
            $table->string('order_no')->index('order_no')->unique();
            $table->string('order_source');
            $table->decimal('total_price', 10);
            $table->decimal('total_delivery_cost', 10)->nullable();
            $table->string('order_status')->default(Utils::STATUS_CREATED);
            $table->string('payment_status')->default(Utils::PAYMENT_STATUS_UNPAID);
            $table->json('coupon_applied')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
