<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            if (!Schema::hasColumn('promos', 'original_price')) {
                $table->decimal('original_price', 12, 2)->nullable()->after('discount_percent');
            }
            if (!Schema::hasColumn('promos', 'final_price')) {
                $table->decimal('final_price', 12, 2)->nullable()->after('original_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('promos', function (Blueprint $table) {
            if (Schema::hasColumn('promos', 'final_price')) {
                $table->dropColumn('final_price');
            }
            if (Schema::hasColumn('promos', 'original_price')) {
                $table->dropColumn('original_price');
            }
        });
    }
};