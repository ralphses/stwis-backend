<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->boolean('opay_enabled')->default(true)->after('whatsapp_order_number');
            $table->boolean('nine_psb_enabled')->default(false)->after('opay_enabled');
            $table->boolean('on_delivery_enabled')->default(true)->after('nine_psb_enabled');
            $table->boolean('whatsapp_enabled')->default(true)->after('on_delivery_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn([
                'opay_enabled',
                'nine_psb_enabled',
                'on_delivery_enabled',
                'whatsapp_enabled',
            ]);
        });
    }
};
