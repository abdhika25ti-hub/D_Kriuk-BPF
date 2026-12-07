@extends('layouts.staff')
@section('title', 'Stok Ayam Matang')

@section('content')
    <div class="page-head">
        <div>
            <h1>Ayam matang</h1>
            <p>Tambahkan ayam setelah selesai dimasak. Stok berkurang otomatis saat kasir mengonfirmasi pembayaran.</p>
        </div>
    </div>

    <section class="card hero-stock" aria-label="Stok ayam matang">
        <div class="num">@qty($ayam->quantity)<small>{{ $ayam->unit }}</small></div>
        <div class="meta">
            <h2>Stok saat ini</h2>
            <p>
                Status: <strong>{{ $ayam->statusLabel() }}</strong>. Batas minimum @qty($ayam->min_stock) {{ $ayam->unit }}
                (diatur owner).
            </p>
            <div class="meter" role="img" aria-label="Isi stok ayam"><i style="width: {{ max($ayam->fillPercent(), $ayam->isOut() ? 0 : 4) }}%"></i></div>
        </div>
    </section>

    <div class="grid cols-2" style="margin-top:22px">
        <section class="card">
            <h2>Tambah ayam matang</h2>

            <form method="POST" action="{{ route('dapur.ayam.tambah') }}" class="form">
                @csrf

                <div class="field">
                    <label for="jumlah">Jumlah (potong)</label>
                    <input class="input" type="number" id="jumlah" name="jumlah" min="1" max="9999" step="1"
                        value="{{ old('jumlah') }}" required>
                    @error('jumlah') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="keterangan">Keterangan</label>
                    <input class="input" type="text" id="keterangan" name="keterangan" maxlength="255"
                        value="{{ old('keterangan') }}" placeholder="Hasil masak pagi">
                    <div class="hint">Waktu dan nama petugas tercatat otomatis.</div>
                    @error('keterangan') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan stok masuk</button>
            </form>
        </section>

        <section class="card">
            <h2>Koreksi stok</h2>

            <form method="POST" action="{{ route('dapur.ayam.koreksi') }}" class="form"
                data-confirm="Stok ayam akan diubah ke angka baru. Lanjutkan?">
                @csrf

                <div class="field">
                    <label for="stok_baru">Jumlah sebenarnya di etalase (potong)</label>
                    <input class="input" type="number" id="stok_baru" name="stok_baru" min="0" max="99999" step="1"
                        value="{{ old('stok_baru', (int) $ayam->quantity) }}" required>
                    @error('stok_baru') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="alasan">Alasan koreksi</label>
                    <input class="input" type="text" id="alasan" name="alasan" minlength="5" maxlength="255"
                        value="{{ old('alasan') }}" placeholder="Contoh: 2 potong jatuh saat dikemas" required>
                    @error('alasan') <div class="error">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-ghost">Simpan koreksi</button>
            </form>
        </section>
    </div>

    <section class="card" style="margin-top:22px">
        <h2>Riwayat stok ayam</h2>

        <div class="segmented no-print" style="margin-bottom:16px">
            <a href="{{ route('dapur.ayam') }}" @if (! $jenis) aria-current="true" @endif>Semua</a>
            @foreach (\App\Models\StockMovement::TYPES as $key => $label)
                <a href="{{ route('dapur.ayam', ['jenis' => $key]) }}" @if ($jenis === $key) aria-current="true" @endif>{{ $label }}</a>
            @endforeach
        </div>

        @include('partials.movement-table', ['movements' => $movements, 'showItem' => false, 'cancel' => true])
    </section>
@endsection
