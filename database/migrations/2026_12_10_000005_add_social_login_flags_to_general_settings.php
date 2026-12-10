<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->boolean('google_login_enabled')->default(true)->after('whatsapp_enabled');
            $table->boolean('facebook_login_enabled')->default(false)->after('google_login_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('general_settings', function (Blueprint $table) {
            $table->dropColumn(['google_login_enabled', 'facebook_login_enabled']);
        });
    }
};
