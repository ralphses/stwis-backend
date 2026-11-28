<?php

use App\Utils\Utils;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('reference')->unique();
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('preferred_notification_channel')->default(Utils::NOTIFICATION_CHANNEL_EMAIL);
            $table->string('two_factor_authentication_channel')->default(Utils::NOTIFICATION_CHANNEL_SMS);
            $table->boolean('two_factor_authentication_enabled')->default(false);
            $table->string('phone')->nullable()->unique();
            $table->string('role')->default(Utils::USER_ROLE_CUSTOMER);
            $table->string('status')->default(Utils::USER_STATUS_ACTIVE);
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->json('coupons')->nullable();

            $table->boolean('has_whatsapp_account')->default(false);

            $table->index('reference');
            $table->index('email');
            $table->index('phone');
            $table->foreignId('locked_by')->nullable()->constrained('users');

            $table->rememberToken();

            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps();
        });

//        DB::statement('ALTER TABLE users ADD CONSTRAINT check_email_or_phone CHECK (email IS NOT NULL OR phone IS NOT NULL)');

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->boolean('is_otp');
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
