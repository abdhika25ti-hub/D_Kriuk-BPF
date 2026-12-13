<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();

            // ID barang yang dibaca manusia, mis. BB-0001
            $table->string('code', 20)->nullable()->unique();

            // ayam_matang | bahan_baku | perlengkapan
            $table->string('type', 20)->index();

            $table->string('name');
            $table->string('category', 60)->nullable();
            $table->string('unit', 20);

            $table->decimal('quantity', 12, 2)->default(0);
            $table->decimal('min_stock', 12, 2)->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_items');
    }
};
