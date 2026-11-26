<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Identitas pesanan
            $table->string('order_code')->unique();
            $table->string('customer_name');

            // Informasi pembayaran
            $table->string('payment_method');
            $table->decimal('total_price', 12, 2);

            // Status pembayaran
            $table->string('payment_status')
                  ->default('Menunggu Pembayaran');

            // Status pesanan
            $table->string('order_status')
                  ->default('Pesanan Masuk');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
