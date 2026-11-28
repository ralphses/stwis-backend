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
        Schema::create('customer_supports', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('handled_by')->nullable()->constrained('users');

            $table->string('ticket_no')->unique();
            $table->string('subject');
            $table->string('reference')->index('idx_reference');
            $table->string('image')->nullable();
            $table->string('priority');
            $table->string('status')->default(Utils::STATUS_CREATED);
            $table->string('department');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_supports');
    }
};
