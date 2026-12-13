<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_item_id')
                  ->constrained('stock_items')
                  ->restrictOnDelete();

            // masuk | keluar | koreksi | pembatalan
            $table->string('type', 20)->index();

            // bertanda: positif menambah, negatif mengurangi
            $table->decimal('quantity_change', 12, 2);
            $table->decimal('stock_before', 12, 2);
            $table->decimal('stock_after', 12, 2);

            $table->text('note')->nullable();

            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // diisi saat stok ayam berkurang karena pembayaran pesanan
            $table->foreignId('order_id')
                  ->nullable()
                  ->constrained('orders')
                  ->nullOnDelete();

            // diisi pada pergerakan bertipe pembatalan
            $table->foreignId('reversal_of_id')
                  ->nullable()
                  ->constrained('stock_movements')
                  ->restrictOnDelete();

            $table->dateTime('occurred_at')->index();

            $table->timestamps();

            $table->index(['stock_item_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
