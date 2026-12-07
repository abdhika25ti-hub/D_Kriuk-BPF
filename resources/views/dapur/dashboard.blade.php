@extends('layouts.staff')
@section('title', 'Dashboard Dapur')

@section('content')
    <div class="page-head">
        <div>
            <h1>Dapur</h1>
            <p>{{ now()->translatedFormat('l, d F Y') }}. Catat ayam yang sudah matang dan pantau bahan serta perlengkapan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('dapur.ayam') }}" class="btn btn-yellow">Tambah ayam matang</a>
        </div>
    </div>

    <section class="card hero-stock" aria-label="Stok ayam matang">
        <div class="num">@qty($ayam->quantity)<small>{{ $ayam->unit }}</small></div>
        <div class="meta">
            <h2>Ayam matang siap jual</h2>
            <p>
                @if ($ayam->isOut())
                    Stok habis. Pesanan berbayar yang berisi ayam tidak bisa dikonfirmasi sebelum ada tambahan.
                @elseif ($ayam->isLow())
                    Stok menipis, batas minimum @qty($ayam->min_stock) {{ $ayam->unit }}. Siap-siap masak lagi.
                @else
                    Stok aman. Batas minimum @qty($ayam->min_stock) {{ $ayam->unit }}.
                @endif
            </p>
            <div class="meter" role="img" aria-label="Isi stok ayam"><i style="width: {{ max($ayam->fillPercent(), $ayam->isOut() ? 0 : 4) }}%"></i></div>
        </div>
    </section>

    <div class="grid cols-4" style="margin-top:22px">
        <div class="card stat">
            <div class="label">Dimasak hari ini</div>
            <div class="num">@qty($today['masak'])</div>
            <div class="sub">potong ayam dicatat masuk</div>
        </div>

        <div class="card stat">
            <div class="label">Terjual hari ini</div>
            <div class="num">@qty($today['terjual'])</div>
            <div class="sub">potong, dari pembayaran terkonfirmasi</div>
        </div>

        <div class="card stat {{ $counts['bahan_low'] ? 'warn' : '' }}">
            <div class="label">Bahan baku menipis</div>
            <div class="num">{{ $counts['bahan_low'] }}</div>
            <div class="sub">dari {{ $counts['bahan'] }} bahan aktif</div>
        </div>

        <div class="card stat {{ $counts['perlengkapan_low'] ? 'warn' : '' }}">
            <div class="label">Perlengkapan menipis</div>
            <div class="num">{{ $counts['perlengkapan_low'] }}</div>
            <div class="sub">dari {{ $counts['perlengkapan'] }} barang aktif</div>
        </div>
    </div>

    <div class="grid main-side" style="margin-top:22px">
        <section class="card">
            <h2>Perlu diisi ulang</h2>

            <ul class="list">
                @forelse ($lowItems as $item)
                    <li>
                        <div>
                            <div class="name">{{ $item->name }}</div>
                            <div class="sub">{{ $item->typeLabel() }} · @qty($item->quantity) {{ $item->unit }} dari batas @qty($item->min_stock)</div>
                        </div>
                        <div style="display:flex; gap:10px; align-items:center">
                            <span class="chip chip-{{ $item->statusKey() }}">{{ $item->statusLabel() }}</span>
                            <a class="btn btn-ghost btn-sm" href="{{ route('dapur.masuk', ['item' => $item->id]) }}">Catat masuk</a>
                        </div>
                    </li>
                @empty
                    <li><span class="sub">Semua bahan dan perlengkapan di atas batas minimum.</span></li>
                @endforelse
            </ul>
        </section>

        <section class="card">
            <h2>Aktivitas terakhir</h2>

            <ul class="list">
                @forelse ($recent as $m)
                    <li>
                        <div>
                            <div class="name">{{ $m->item->name }}</div>
                            <div class="sub">{{ $m->typeLabel() }} · {{ $m->user?->name ?? 'sistem' }} · {{ $m->occurred_at->diffForHumans() }}</div>
                        </div>
                        <span class="{{ (float) $m->quantity_change >= 0 ? 'plus' : 'minus' }}">
                            {{ (float) $m->quantity_change >= 0 ? '+' : '-' }}@qty(abs((float) $m->quantity_change))
                        </span>
                    </li>
                @empty
                    <li><span class="sub">Belum ada catatan stok.</span></li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
