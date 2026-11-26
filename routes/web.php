<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\KasirController;

Route::get('/home', function () {
    return view('/home');

});

Route::get('/menu', function () {
    return view('menu');
});

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');

Route::get('/kasir/{id}', [KasirController::class, 'detail'])->name('kasir.detail');

Route::post('/kasir/{id}/konfirmasi-pembayaran', [KasirController::class, 'konfirmasiPembayaran'])
    ->name('kasir.konfirmasiPembayaran');
