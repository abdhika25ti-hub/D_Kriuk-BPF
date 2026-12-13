@extends('layouts.staff')
@section('title', $mode === 'masuk' ? 'Barang Masuk' : 'Barang Keluar')

@php
    $isIn = $mode === 'masuk';
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $isIn ? 'Barang masuk' : 'Barang keluar' }}</h1>
            <p>
                @if ($isIn)
                    Catat bahan baku atau perlengkapan yang diterima dari supplier. Stok bertambah otomatis.
                @else
                    Catat bahan baku atau perlengkapan yang dipakai. Stok berkurang otomatis dan tidak bisa di bawah nol.
                @endif
            </p>
        </div>
    </div>

    <div class="grid main-side">
        <section class="card">
            <form method="POST" action="{{ route($isIn ? 'dapur.masuk.store' : 'dapur.keluar.store') }}" class="form">
                @csrf

                <div class="field">
                    <label for="stock_item_id">Barang</label>
                    <select class="input" id="stock_item_id" name="stock_item_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($items->groupBy('type') as $type => $group)
                            <optgroup label="{{ \App\Models\StockItem::TYPES[$type] }}">
                                @foreach ($group as $item)
                                    <option value="{{ $item->id }}" @selected((int) old('stock_item_id', $selected) === $item->id)>
                                        {{ $item->name }} (stok @qty($item->quantity) {{ $item->unit }})
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('stock_item_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="field">
                        <label for="jumlah">Jumlah {{ $isIn ? 'diterima' : 'dipakai' }}</label>
                        <input class="input" type="number" id="jumlah" name="jumlah" min="0.01" step="0.01"
                            value="{{ old('jumlah') }}" required>
                        @error('jumlah') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <div class="field">
                        <label for="tanggal">{{ $isIn ? 'Tanggal penerimaan' : 'Tanggal pemakaian' }}</label>
                        <input class="input" type="date" id="tanggal" name="tanggal" max="{{ now()->toDateString() }}"
                            value="{{ old('tanggal', now()->toDateString()) }}">
                        @error('tanggal') <div class="error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="keterangan">{{ $isIn ? 'Keterangan' : 'Keterangan penggunaan' }}</label>
                    <textarea class="input" id="keterangan" name="keterangan" maxlength="255" required
                        placeholder="{{ $isIn ? 'Contoh: kiriman supplier, nota 1234' : 'Contoh: dipakai untuk masak pagi' }}">{{ old('keterangan') }}</textarea>
                    @error('keterangan') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">{{ $isIn ? 'Simpan barang masuk' : 'Simpan barang keluar' }}</button>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Catatan terakhir</h2>
            <ul class="list">
                @forelse ($recent as $m)
                    <li>
                        <div>
                            <div class="name">{{ $m->item->name }}</div>
                            <div class="sub">{{ $m->occurred_at->translatedFormat('d M Y') }} · {{ $m->user?->name ?? '-' }}</div>
                        </div>
                        <span class="{{ (float) $m->quantity_change >= 0 ? 'plus' : 'minus' }}">
                            {{ (float) $m->quantity_change >= 0 ? '+' : '-' }}@qty(abs((float) $m->quantity_change)) {{ $m->item->unit }}
                        </span>
                    </li>
                @empty
                    <li><span class="sub">Belum ada catatan.</span></li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection
