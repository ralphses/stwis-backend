<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $foreignKey = $this->userIdForeignKeyName();

        if ($foreignKey !== null) {
            Schema::table('business_partner_requests', function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey);
            });
        }

        Schema::table('business_partner_requests', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        $foreignKey = $this->userIdForeignKeyName();

        if ($foreignKey !== null) {
            Schema::table('business_partner_requests', function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey);
            });
        }

        Schema::table('business_partner_requests', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    private function userIdForeignKeyName(): ?string
    {
        foreach (Schema::getForeignKeys('business_partner_requests') as $foreignKey) {
            if ($foreignKey['columns'] === ['user_id']) {
                return $foreignKey['name'];
            }
        }

        return null;
    }
};
