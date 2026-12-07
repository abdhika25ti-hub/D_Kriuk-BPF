@extends('layouts.staff')
@section('title', 'Laporan Penjualan')

@section('content')
    <div class="page-head">
        <div>
            <h1>Laporan penjualan</h1>
            <p class="no-print">Dihitung dari pesanan yang pembayarannya sudah dikonfirmasi kasir.</p>
            <p style="font-weight:700; color:var(--ink)">{{ $periods[$period] }}: {{ $label }}</p>
        </div>

        <div class="actions no-print">
            <button type="button" class="btn btn-ghost" data-print>Cetak</button>
            <a class="btn btn-yellow" href="{{ route('owner.laporan.csv', ['periode' => $period, 'tanggal' => $date->toDateString()]) }}">Unduh CSV</a>
        </div>
    </div>

    <form method="GET" class="filters no-print">
        <div class="field" style="flex:0 0 auto">
            <label>Periode</label>
            <div class="segmented">
                @foreach ($periods as $key => $text)
                    <a href="{{ route('owner.laporan', ['periode' => $key, 'tanggal' => $date->toDateString()]) }}" @if ($period === $key) aria-current="true" @endif>{{ $text }}</a>
                @endforeach
            </div>
        </div>

        <div class="field" style="flex:0 0 auto">
            <label for="tanggal">Tanggal acuan</label>
            <input type="hidden" name="periode" value="{{ $period }}">
            <input class="input" type="date" id="tanggal" name="tanggal" value="{{ $date->toDateString() }}">
        </div>

        <div class="btns">
            <button class="btn btn-ghost" type="submit">Tampilkan</button>
            <a class="btn btn-ghost" href="{{ route('owner.laporan', ['periode' => $period, 'tanggal' => $prev]) }}">Sebelumnya</a>
            <a class="btn btn-ghost" href="{{ route('owner.laporan', ['periode' => $period, 'tanggal' => $next]) }}">Berikutnya</a>
        </div>
    </form>

    <div class="grid cols-4">
        <div class="card stat">
            <div class="label">Total transaksi</div>
            <div class="num">{{ $summary['transactions'] }}</div>
        </div>
        <div class="card stat">
            <div class="label">Total pendapatan</div>
            <div class="num">@rp($summary['revenue'])</div>
        </div>
        <div class="card stat">
            <div class="label">Produk terjual</div>
            <div class="num">{{ $summary['items'] }}</div>
        </div>
        <div class="card stat">
            <div class="label">Ayam terjual</div>
            <div class="num">{{ $summary['chicken'] }}</div>
            <div class="sub">potong</div>
        </div>
    </div>

    <div class="grid main-side" style="margin-top:22px">
        <section class="card">
            <h2>Per hari</h2>
            <div class="table-wrap">
                <table class="data" style="min-width:0">
                    <thead>
                        <tr><th>Tanggal</th><th class="num">Transaksi</th><th class="num">Pendapatan</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($daily as $row)
                            <tr>
                                <td>{{ $row['date']->translatedFormat('D, d M Y') }}</td>
                                <td class="num">{{ $row['transactions'] }}</td>
                                <td class="num">@rp($row['revenue'])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="card">
            <h2>Produk terlaris</h2>
            <ul class="list">
                @forelse ($top as $p)
                    <li>
                        <div>
                            <div class="name">{{ $p->product_name }}</div>
                            <div class="sub">@rp($p->revenue)</div>
                        </div>
                        <strong>{{ $p->qty }}</strong>
                    </li>
                @empty
                    <li><span class="sub">Belum ada penjualan di periode ini.</span></li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
