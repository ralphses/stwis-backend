<?php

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

        Schema::create('hero_section_settings', function (Blueprint $table) {
            $table->id();
            $table->string('small_heading');
            $table->string('primary_heading');
            $table->string('secondary_heading')->nullable();
            $table->string('shop_now_link');
            $table->string('bg_color');
            $table->string('description');
            $table->string('image');
            $table->string('type');
            $table->string('reference')->index('idx_hero_reference');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_section_settings');
    }
};
