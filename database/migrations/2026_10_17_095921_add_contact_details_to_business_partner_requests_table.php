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
        Schema::table('business_partner_requests', function (Blueprint $table) {
            $table->string('contact_name', 150)->nullable()->after('business_address');
            $table->string('email', 150)->nullable()->after('contact_name');
            $table->string('phone', 50)->nullable()->after('email');
            $table->text('description')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_partner_requests', function (Blueprint $table) {
            $table->dropColumn(['contact_name', 'email', 'phone', 'description']);
        });
    }
};
