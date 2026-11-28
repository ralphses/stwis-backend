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
        Schema::create('business_partner_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->text('business_address');
            $table->string('reference')->index("idx_partner_request_business_name");
            $table->text('status')->default(Utils::STATUS_CREATED);
            $table->timestamps();
        });

        // Pivot table for product categories
        Schema::create('business_partner_request_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_partner_request_id');
            $table->foreign('business_partner_request_id', 'bpr_category_request_fk')
                ->references('id')
                ->on('business_partner_requests')
                ->onDelete('cascade');

            $table->foreignId('product_category_id');
            $table->foreign('product_category_id', 'bpr_category_product_fk')
                ->references('id')
                ->on('product_categories')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_partner_request_category');
        Schema::dropIfExists('business_partner_requests');
    }
};
