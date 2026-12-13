@extends('layouts.staff')
@section('title', ($item->exists ? 'Edit ' : 'Tambah ').$meta['noun'])

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $item->exists ? 'Edit '.$meta['noun'] : 'Tambah '.$meta['noun'] }}</h1>
            @if ($item->exists)
                <p>{{ $item->code }} · stok sekarang <strong>@qty($item->quantity) {{ $item->unit }}</strong>. Jumlah stok diubah lewat barang masuk atau keluar.</p>
            @else
                <p>Isi stok awal jika barang sudah ada di dapur. Stok awal tercatat sebagai barang masuk.</p>
            @endif
        </div>
    </div>

    <section class="card" style="max-width:720px">
        <form method="POST"
            action="{{ $item->exists ? route('dapur.'.$meta['slug'].'.update', $item) : route('dapur.'.$meta['slug'].'.store') }}"
            class="form">
            @csrf
            @if ($item->exists) @method('PUT') @endif

            <div class="field">
                <label for="name">Nama barang</label>
                <input class="input" type="text" id="name" name="name" maxlength="100" value="{{ old('name', $item->name) }}" required>
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="field">
                    <label for="category">Kategori</label>
                    <input class="input" type="text" id="category" name="category" maxlength="60" list="categoryList"
                        value="{{ old('category', $item->category) }}" required>
                    <datalist id="categoryList">
                        @foreach ($categories as $category)
                            <option value="{{ $category }}">
                        @endforeach
                    </datalist>
                    @error('category') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="unit">Satuan</label>
                    <select class="input" id="unit" name="unit" required>
                        @foreach (\App\Models\StockItem::UNITS as $unit)
                            <option value="{{ $unit }}" @selected(old('unit', $item->unit) === $unit)>{{ $unit }}</option>
                        @endforeach
                    </select>
                    @error('unit') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label for="min_stock">Batas minimum stok</label>
                    <input class="input" type="number" id="min_stock" name="min_stock" min="0" step="0.01"
                        value="{{ old('min_stock', (float) $item->min_stock) }}" required>
                    <div class="hint">Peringatan "menipis" muncul saat stok sama dengan atau di bawah angka ini.</div>
                    @error('min_stock') <div class="error">{{ $message }}</div> @enderror
                </div>

                @unless ($item->exists)
                    <div class="field">
                        <label for="stok_awal">Stok awal (opsional)</label>
                        <input class="input" type="number" id="stok_awal" name="stok_awal" min="0" step="0.01"
                            value="{{ old('stok_awal') }}">
                        @error('stok_awal') <div class="error">{{ $message }}</div> @enderror
                    </div>
                @endunless
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap">
                <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Simpan perubahan' : 'Tambah' }}</button>
                <a href="{{ route('dapur.'.$meta['slug'].'.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </section>
@endsection
