<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class KasirController extends Controller
{
    public function index()
    {
        $orders = Order::with('details')
            ->latest()
            ->get();

        return view('kasir.index', compact('orders'));
    }

    public function detail($id)
{
    $order = Order::with('details')->findOrFail($id);

    return view('kasir.detail', compact('order'));
}

public function konfirmasiPembayaran($id)
{
    $order = Order::findOrFail($id);

    if ($order->payment_status !== 'Menunggu Pembayaran') {
        return back()->with('error', 'Pembayaran sudah dikonfirmasi.');
    }

    $order->update([
        'payment_status' => 'Lunas',
        'order_status' => 'Sedang Disiapkan',
    ]);

    return redirect()
        ->route('kasir.detail', $id)
        ->with('success', 'Pembayaran berhasil dikonfirmasi!');
}
}



