<?php

namespace Database\Seeders;

use App\Models\StockItem;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun awal dan data master stok. Aman dijalankan berulang (tidak membuat duplikat).
     * Ganti password akun ini setelah login pertama.
     */
    public function run(): void
    {
        $accounts = [
            ['Owner DKRIUK', 'owner', 'owner@dkriuk.test', User::ROLE_OWNER, 'owner12345'],
            ['Kasir DKRIUK', 'kasir', 'kasir@dkriuk.test', User::ROLE_KASIR, 'kasir12345'],
            ['Dapur DKRIUK', 'dapur', 'dapur@dkriuk.test', User::ROLE_DAPUR, 'dapur12345'],
        ];

        foreach ($accounts as [$name, $username, $email, $role, $password]) {
            // Password hanya diisi saat akun baru dibuat, tidak menimpa password yang sudah diganti.
            $user = User::firstOrNew(['username' => $username]);

            if (! $user->exists) {
                $user->password = $password;
            }

            $user->fill(['name' => $name, 'email' => $email, 'role' => $role, 'is_active' => true])->save();
        }

        $stock = app(StockService::class);
        $stock->ayam();

        // Data master awal, stok 0. Stok sebenarnya dicatat petugas dapur.
        $master = [
            StockItem::TYPE_BAHAN => [
                ['Tepung', 'Tepung', 'Kg', 5],
                ['Beras', 'Beras', 'Kg', 10],
                ['Minyak goreng', 'Minyak', 'Liter', 10],
                ['Bumbu marinasi', 'Bumbu', 'Kg', 2],
                ['Saus', 'Saus', 'Liter', 3],
            ],
            StockItem::TYPE_PERLENGKAPAN => [
                ['Plastik kemasan', 'Kemasan', 'Pack', 3],
                ['Kertas nasi', 'Kemasan', 'Pack', 3],
                ['Kotak makanan', 'Kemasan', 'Pack', 3],
                ['Tisu', 'Pendukung', 'Pack', 5],
            ],
        ];

        foreach ($master as $type => $rows) {
            foreach ($rows as [$name, $category, $unit, $min]) {
                if (! StockItem::where('type', $type)->where('name', $name)->exists()) {
                    $stock->createItem([
                        'type' => $type,
                        'name' => $name,
                        'category' => $category,
                        'unit' => $unit,
                        'min_stock' => $min,
                    ], null);
                }
            }
        }
    }
}
