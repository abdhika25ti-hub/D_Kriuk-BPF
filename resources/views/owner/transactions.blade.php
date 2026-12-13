@extends('layouts.staff')
@section('title', 'Transaksi')

@section('content')
    <div class="page-head">
        <div>
            <h1>Riwayat transaksi</h1>
            <p>Semua pesanan, termasuk yang belum dibayar. Pesanan belum dibayar tidak masuk hitungan pendapatan.</p>
        </div>
    </div>

    <section class="card">
        <form method="GET" class="filters no-print">
            <div class="field grow">
                <label for="q">Cari kode atau nama</label>
                <input class="input" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Kode pesanan atau nama pelanggan">
            </div>

            <div class="field">
                <label for="dari">Dari tanggal</label>
                <input class="input" type="date" id="dari" name="dari" value="{{ $filters['dari'] ?? '' }}">
            </div>

            <div class="field">
                <label for="sampai">Sampai tanggal</label>
                <input class="input" type="date" id="sampai" name="sampai" value="{{ $filters['sampai'] ?? '' }}">
            </div>

            <div class="field">
                <label for="pembayaran">Status pembayaran</label>
                <select class="input" id="pembayaran" name="pembayaran">
                    <option value="">Semua</option>
                    @foreach ($paymentStatuses as $s)
                        <option value="{{ $s }}" @selected(($filters['pembayaran'] ?? '') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="status">Status pesanan</label>
                <select class="input" id="status" name="status">
                    <option value="">Semua</option>
                    @foreach ($orderStatuses as $s)
                        <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="btns">
                <button class="btn btn-ghost" type="submit">Terapkan</button>
                <a class="btn btn-ghost" href="{{ route('owner.transaksi') }}">Atur ulang</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th class="num">Item</th>
                        <th class="num">Total</th>
                        <th>Metode</th>
                        <th>Pembayaran</th>
                        <th>Status pesanan</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $o)
                        <tr>
                            <td class="name">{{ $o->order_code }}</td>
                            <td>{{ $o->customer_name }}</td>
                            <td>{{ $o->created_at->translatedFormat('d M Y') }}<div class="sub">{{ $o->created_at->format('H:i') }}</div></td>
                            <td class="num">{{ (int) $o->item_count }}</td>
                            <td class="num">@rp($o->total_price)</td>
                            <td>{{ $o->payment_method }}</td>
                            <td><span class="chip {{ $o->isPaid() ? 'chip-ok' : 'chip-low' }}">{{ $o->payment_status }}</span></td>
                            <td>{{ $o->order_status }}</td>
                            <td><a class="btn btn-ghost btn-sm" href="{{ route('owner.transaksi.show', $o) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="empty">Tidak ada transaksi yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </section>
@endsection
