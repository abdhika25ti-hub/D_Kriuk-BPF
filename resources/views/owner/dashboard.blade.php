@extends('layouts.staff')
@section('title', 'Dashboard Owner')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ringkasan toko</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}. Hanya pesanan dengan pembayaran terkonfirmasi yang dihitung sebagai pendapatan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('owner.laporan') }}" class="btn btn-yellow">Lihat laporan</a>
        </div>
    </div>

    <div class="grid cols-4">
        <div class="card stat">
            <div class="label">Pendapatan hari ini</div>
            <div class="num">@rp($today['revenue'])</div>
        </div>
        <div class="card stat">
            <div class="label">Transaksi hari ini</div>
            <div class="num">{{ $today['transactions'] }}</div>
            <div class="sub">pembayaran terkonfirmasi</div>
        </div>
        <div class="card stat">
            <div class="label">Ayam terjual</div>
            <div class="num">{{ $today['chicken'] }}</div>
            <div class="sub">potong hari ini</div>
        </div>
        <div class="card stat">
            <div class="label">Pesanan selesai</div>
            <div class="num">{{ $today['completed'] }}</div>
            <div class="sub">sudah diambil pelanggan</div>
        </div>
    </div>

    <div class="grid main-side" style="margin-top:22px">
        <section class="card">
            <h2>Penjualan 7 hari terakhir <small>pendapatan per hari</small></h2>

            <div class="bars" role="img" aria-label="Grafik pendapatan 7 hari terakhir">
                @foreach ($chart as $row)
                    <div class="col {{ $row['date']->isToday() ? 'today' : '' }}" title="{{ $row['date']->translatedFormat('d M') }}: @rp($row['revenue']), {{ $row['transactions'] }} transaksi">
                        <span class="val">{{ $row['revenue'] > 0 ? number_format($row['revenue'] / 1000, 0, ',', '.').'rb' : '0' }}</span>
                        <div class="bar" style="height: {{ round(($row['revenue'] / $chartMax) * 100) }}%"></div>
                        <span class="day">{{ $row['date']->translatedFormat('D') }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="card">
            <h2>Stok ayam matang</h2>
            <div class="display" style="font-weight:900; font-size:56px; line-height:1; letter-spacing:-.05em">
                @qty($ayam->quantity) <small style="font-size:18px; letter-spacing:0; font-weight:600; color:var(--muted)">{{ $ayam->unit }}</small>
            </div>
            <div style="margin-top:12px">@include('partials.stock-status', ['item' => $ayam])</div>
            <p class="sub" style="margin-top:12px; color:var(--muted)">Batas minimum @qty($ayam->min_stock) {{ $ayam->unit }}.</p>
        </section>
    </div>

    <section class="card" style="margin-top:22px">
        <h2>Ringkasan periode</h2>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th class="num">Transaksi</th>
                        <th class="num">Pendapatan</th>
                        <th class="num">Produk terjual</th>
                        <th class="num">Ayam terjual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $label => $p)
                        <tr>
                            <td class="name">{{ $label }}</td>
                            <td class="num">{{ $p['transactions'] }}</td>
                            <td class="num">@rp($p['revenue'])</td>
                            <td class="num">{{ $p['items'] }}</td>
                            <td class="num">{{ $p['chicken'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="grid cols-2" style="margin-top:22px">
        <section class="card">
            <h2>Menu terlaris bulan ini</h2>
            <ul class="list">
                @forelse ($top as $p)
                    <li>
                        <div>
                            <div class="name">{{ $p->product_name }}</div>
                            <div class="sub">@rp($p->revenue)</div>
                        </div>
                        <strong>{{ $p->qty }} terjual</strong>
                    </li>
                @empty
                    <li><span class="sub">Belum ada penjualan bulan ini.</span></li>
                @endforelse
            </ul>
        </section>

        <section class="card">
            <h2>Stok perlu perhatian <small><a href="{{ route('owner.stok', ['menipis' => 1]) }}">lihat semua</a></small></h2>
            <ul class="list">
                @forelse ($lowItems as $item)
                    <li>
                        <div>
                            <div class="name">{{ $item->name }}</div>
                            <div class="sub">{{ $item->typeLabel() }} · @qty($item->quantity) {{ $item->unit }} dari batas @qty($item->min_stock)</div>
                        </div>
                        <span class="chip chip-{{ $item->statusKey() }}">{{ $item->statusLabel() }}</span>
                    </li>
                @empty
                    <li><span class="sub">Semua stok di atas batas minimum.</span></li>
                @endforelse
            </ul>
        </section>
    </div>

    <section class="card" style="margin-top:22px">
        <h2>Transaksi terbaru <small><a href="{{ route('owner.transaksi') }}">lihat semua</a></small></h2>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Kode</th><th>Pelanggan</th><th>Waktu</th><th class="num">Total</th><th>Pembayaran</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($recent as $o)
                        <tr>
                            <td><a href="{{ route('owner.transaksi.show', $o) }}" class="name">{{ $o->order_code }}</a></td>
                            <td>{{ $o->customer_name }}</td>
                            <td>{{ $o->created_at->translatedFormat('d M, H:i') }}</td>
                            <td class="num">@rp($o->total_price)</td>
                            <td><span class="chip {{ $o->isPaid() ? 'chip-ok' : 'chip-low' }}">{{ $o->payment_status }}</span></td>
                            <td>{{ $o->order_status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
