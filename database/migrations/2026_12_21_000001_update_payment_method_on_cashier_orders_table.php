<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cashier_orders')) {
            Schema::table('cashier_orders', function (Blueprint $table) {
                $table->string('payment_method', 50)->default('cash')->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('cashier_orders')) {
            Schema::table('cashier_orders', function (Blueprint $table) {
                $table->enum('payment_method', ['cash', 'transfer'])->default('cash')->change();
            });
        }
    }
};
