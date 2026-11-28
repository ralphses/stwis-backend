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
        Schema::create('support_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('customer_supports');
            $table->foreignId('sender_id')->constrained('users');
            $table->text('message');
            $table->string('reference')->index('idx_support_reference');
            $table->string('image')->nullable();
            $table->string('status')->default(Utils::SUPPORT_MESSAGE_STATUS_UNREAD);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_messages');
    }
};
