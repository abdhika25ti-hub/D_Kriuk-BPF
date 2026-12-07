{{-- Butuh $filters, $items, $action (URL). --}}
<form method="GET" action="{{ $action }}" class="filters no-print">
    <div class="field grow">
        <label for="q">Cari</label>
        <input class="input" type="search" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama barang, ID, atau keterangan">
    </div>

    <div class="field">
        <label for="tipe">Kelompok</label>
        <select class="input" id="tipe" name="tipe">
            <option value="">Semua</option>
            @foreach (\App\Models\StockItem::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(($filters['tipe'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="jenis">Jenis</label>
        <select class="input" id="jenis" name="jenis">
            <option value="">Semua</option>
            @foreach (\App\Models\StockMovement::TYPES as $key => $label)
                <option value="{{ $key }}" @selected(($filters['jenis'] ?? '') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="item">Barang</label>
        <select class="input" id="item" name="item">
            <option value="">Semua</option>
            @foreach ($items as $it)
                <option value="{{ $it->id }}" @selected((string) ($filters['item'] ?? '') === (string) $it->id)>{{ $it->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="dari">Dari tanggal</label>
        <input class="input" type="date" id="dari" name="dari" value="{{ $filters['dari'] ?? '' }}">
    </div>

    <div class="field">
        <label for="sampai">Sampai tanggal</label>
        <input class="input" type="date" id="sampai" name="sampai" value="{{ $filters['sampai'] ?? '' }}">
    </div>

    <div class="btns">
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="{{ $action }}">Atur ulang</a>
    </div>
</form>
