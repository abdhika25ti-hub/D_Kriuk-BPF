<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dateTime('paid_at')->nullable()->index()->after('order_status');

            $table->foreignId('confirmed_by')
                  ->nullable()
                  ->after('paid_at')
                  ->constrained('users')
                  ->nullOnDelete();
        });

        // Pesanan lama yang sudah lunas: pakai waktu terakhir diperbarui.
        DB::table('orders')
            ->where('payment_status', 'Lunas')
            ->whereNull('paid_at')
            ->update(['paid_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('confirmed_by');
            $table->dropIndex(['paid_at']);
            $table->dropColumn('paid_at');
        });
    }
};
