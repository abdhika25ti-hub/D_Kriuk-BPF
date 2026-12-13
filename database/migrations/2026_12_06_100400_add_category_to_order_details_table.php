<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            // ayam | tambahan (nasi dan minuman)
            $table->string('category', 20)->default('ayam')->index()->after('variant');
        });

        // Data lama: semua produk yang namanya tidak diawali "Ayam" adalah tambahan.
        DB::table('order_details')
            ->where('product_name', 'not like', 'Ayam%')
            ->update(['category' => 'tambahan']);
    }

    public function down(): void
    {
        Schema::table('order_details', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn('category');
        });
    }
};
