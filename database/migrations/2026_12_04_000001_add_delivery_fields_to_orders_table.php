<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->default('Online')->after('payment_status');
            $table->string('delivery_method')->nullable()->after('payment_method');
            $table->string('delivery_status')->default('PENDING')->after('payment_method');
            $table->date('estimated_delivery_date')->nullable()->after('delivery_status');
            $table->timestamp('delivered_at')->nullable()->after('estimated_delivery_date');
            $table->decimal('amount_due', 12, 2)->default(0)->after('delivered_at');
            $table->decimal('amount_collected', 12, 2)->default(0)->after('amount_due');
            $table->string('delivery_payment_method')->nullable()->after('amount_collected');
            $table->string('delivery_payment_reference')->nullable()->after('delivery_payment_method');
            $table->text('delivery_failure_reason')->nullable()->after('delivery_payment_reference');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method', 'delivery_method', 'delivery_status', 'estimated_delivery_date', 'delivered_at',
                'amount_due', 'amount_collected', 'delivery_payment_method',
                'delivery_payment_reference', 'delivery_failure_reason',
            ]);
        });
    }
};
