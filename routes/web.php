<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dapur;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\OrderController;
use App\Models\StockItem;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik (customer, tanpa login)
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/home');

Route::get('/home', function () {
    return view('/home');

})->name('home');

Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

/*
|--------------------------------------------------------------------------
| Login pegawai
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Kasir
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->group(function () {
    Route::get('/', [KasirController::class, 'index'])->name('kasir.index');

    Route::get('/{id}', [KasirController::class, 'detail'])->whereNumber('id')->name('kasir.detail');

    Route::post('/{id}/konfirmasi-pembayaran', [KasirController::class, 'konfirmasiPembayaran'])
        ->whereNumber('id')
        ->name('kasir.konfirmasiPembayaran');

    Route::post('/{id}/siap-diambil', [KasirController::class, 'siapDiambil'])
        ->whereNumber('id')
        ->name('kasir.siapDiambil');

    Route::post('/{id}/selesai', [KasirController::class, 'selesai'])
        ->whereNumber('id')
        ->name('kasir.selesai');
});

/*
|--------------------------------------------------------------------------
| Dapur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:dapur'])->prefix('dapur')->name('dapur.')->group(function () {
    Route::get('/', Dapur\DashboardController::class)->name('dashboard');

    // Stok ayam matang
    Route::get('/ayam-matang', [Dapur\AyamController::class, 'index'])->name('ayam');
    Route::post('/ayam-matang/tambah', [Dapur\AyamController::class, 'tambah'])->name('ayam.tambah');
    Route::post('/ayam-matang/koreksi', [Dapur\AyamController::class, 'koreksi'])->name('ayam.koreksi');

    // Bahan baku dan perlengkapan: CRUD dengan controller yang sama
    $groups = [
        'bahan' => ['bahan-baku', StockItem::TYPE_BAHAN],
        'perlengkapan' => ['perlengkapan', StockItem::TYPE_PERLENGKAPAN],
    ];

    foreach ($groups as $slug => [$path, $type]) {
        Route::prefix($path)->name("$slug.")->group(function () use ($slug, $type) {
            $c = Dapur\StockItemController::class;

            Route::get('/', [$c, 'index'])->defaults('type', $type)->defaults('slug', $slug)->name('index');
            Route::get('/tambah', [$c, 'create'])->defaults('type', $type)->defaults('slug', $slug)->name('create');
            Route::post('/', [$c, 'store'])->defaults('type', $type)->defaults('slug', $slug)->name('store');
            Route::get('/{item}/edit', [$c, 'edit'])->defaults('type', $type)->defaults('slug', $slug)->name('edit');
            Route::put('/{item}', [$c, 'update'])->defaults('type', $type)->defaults('slug', $slug)->name('update');
            Route::post('/{item}/aktif', [$c, 'toggle'])->defaults('type', $type)->defaults('slug', $slug)->name('toggle');
        });
    }

    // Barang masuk dan keluar
    Route::get('/barang-masuk', [Dapur\MovementController::class, 'form'])->defaults('mode', 'masuk')->name('masuk');
    Route::post('/barang-masuk', [Dapur\MovementController::class, 'store'])->defaults('mode', 'masuk')->name('masuk.store');
    Route::get('/barang-keluar', [Dapur\MovementController::class, 'form'])->defaults('mode', 'keluar')->name('keluar');
    Route::post('/barang-keluar', [Dapur\MovementController::class, 'store'])->defaults('mode', 'keluar')->name('keluar.store');

    // Riwayat stok
    Route::get('/riwayat', [Dapur\MovementController::class, 'riwayat'])->name('riwayat');
    Route::post('/riwayat/{movement}/batal', [Dapur\MovementController::class, 'batal'])->name('riwayat.batal');
});

/*
|--------------------------------------------------------------------------
| Owner
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', Owner\DashboardController::class)->name('dashboard');

    Route::get('/stok', [Owner\StockController::class, 'index'])->name('stok');
    Route::post('/stok/{item}/batas-minimum', [Owner\StockController::class, 'updateMinimum'])->name('stok.min');
    Route::get('/stok/riwayat', [Owner\StockController::class, 'riwayat'])->name('stok.riwayat');

    Route::get('/transaksi', [Owner\TransactionController::class, 'index'])->name('transaksi');
    Route::get('/transaksi/{order}', [Owner\TransactionController::class, 'show'])->name('transaksi.show');

    Route::get('/laporan', [Owner\ReportController::class, 'index'])->name('laporan');
    Route::get('/laporan/csv', [Owner\ReportController::class, 'csv'])->name('laporan.csv');

    Route::get('/pegawai', [Owner\EmployeeController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/tambah', [Owner\EmployeeController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai', [Owner\EmployeeController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{employee}/edit', [Owner\EmployeeController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{employee}', [Owner\EmployeeController::class, 'update'])->name('pegawai.update');
    Route::post('/pegawai/{employee}/aktif', [Owner\EmployeeController::class, 'toggle'])->name('pegawai.toggle');
});
