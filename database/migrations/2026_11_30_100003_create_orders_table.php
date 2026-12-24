<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number')->unique();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->decimal('total', 12, 2);
                $table->enum('status', [
                    'pending',      // menunggu pembayaran
                    'paid',         // sudah dibayar / bukti diupload
                    'processing',   // sedang diproses
                    'ready',        // siap diambil/dikirim
                    'completed',    // selesai
                    'cancelled',    // dibatalkan
                ])->default('pending');
                $table->text('notes')->nullable();
                $table->string('payment_proof')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
