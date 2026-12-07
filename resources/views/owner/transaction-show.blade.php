@extends('layouts.staff')
@section('title', 'Detail Transaksi')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $order->order_code }}</h1>
            <p>Dipesan {{ $order->created_at->translatedFormat('l, d F Y, H:i') }}.</p>
        </div>
        <div class="actions">
            <a href="{{ route('owner.transaksi') }}" class="btn btn-ghost">Kembali ke daftar</a>
        </div>
    </div>

    <div class="grid cols-3">
        <div class="card stat">
            <div class="label">Pelanggan</div>
            <div class="num" style="font-size:28px">{{ $order->customer_name }}</div>
            <div class="sub">Metode: {{ $order->payment_method }}</div>
        </div>
        <div class="card stat">
            <div class="label">Status</div>
            <div style="margin-top:8px"><span class="chip {{ $order->isPaid() ? 'chip-ok' : 'chip-low' }}">{{ $order->payment_status }}</span></div>
            <div class="sub" style="margin-top:8px">Pesanan: {{ $order->order_status }}</div>
        </div>
        <div class="card stat">
            <div class="label">Pembayaran dikonfirmasi</div>
            @if ($order->paid_at)
                <div class="num" style="font-size:28px">{{ $order->paid_at->translatedFormat('d M, H:i') }}</div>
                <div class="sub">oleh {{ $order->confirmer?->name ?? '-' }}</div>
            @else
                <div class="num" style="font-size:28px">Belum</div>
            @endif
        </div>
    </div>

    <section class="card" style="margin-top:22px">
        <h2>Daftar produk</h2>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Produk</th><th>Varian</th><th class="num">Jumlah</th><th class="num">Harga</th><th class="num">Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach ($order->details as $d)
                        <tr>
                            <td class="name">{{ $d->product_name }}</td>
                            <td>{{ $d->variant ?? '-' }}</td>
                            <td class="num">{{ $d->quantity }}</td>
                            <td class="num">@rp($d->unit_price)</td>
                            <td class="num">@rp($d->subtotal)</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="display" style="text-align:right; font-size:30px; font-weight:900; color:var(--red); margin-top:14px">
            Total @rp($order->total_price)
        </p>
    </section>
@endsection
