@extends('layouts.staff')
@section('title', 'Monitoring Stok')

@section('content')
    <div class="page-head">
        <div>
            <h1>Monitoring stok</h1>
            <p>Owner memantau persediaan dan mengatur batas minimum. Pencatatan stok dilakukan petugas dapur.</p>
        </div>
        <div class="actions">
            <div class="segmented">
                <a href="{{ route('owner.stok') }}" aria-current="true">Stok</a>
                <a href="{{ route('owner.stok.riwayat') }}">Riwayat</a>
            </div>
        </div>
    </div>

    @if ($lowCount > 0)
        <div class="flash error" role="alert">
            {{ $lowCount }} barang aktif ada di batas minimum atau di bawahnya.
            <a href="{{ route('owner.stok', ['menipis' => 1]) }}" style="font-weight:700">Tampilkan hanya yang menipis</a>
        </div>
    @endif

    <section class="card">
        <form method="GET" class="filters no-print">
            <div class="field grow">
                <label for="q">Cari</label>
                <input class="input" type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Nama, ID, atau kategori">
            </div>

            <div class="field">
                <label for="tipe">Kelompok</label>
                <select class="input" id="tipe" name="tipe">
                    <option value="">Semua</option>
                    @foreach (\App\Models\StockItem::TYPES as $key => $label)
                        <option value="{{ $key }}" @selected($tipe === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field" style="flex:0 0 auto">
                <label for="menipis" style="display:flex; gap:8px; align-items:center; padding:12px 0; font-weight:600">
                    <input type="checkbox" id="menipis" name="menipis" value="1" @checked(request()->boolean('menipis'))>
                    Hanya yang menipis
                </label>
            </div>

            <div class="btns">
                <button class="btn btn-ghost" type="submit">Terapkan</button>
                <a class="btn btn-ghost" href="{{ route('owner.stok') }}">Atur ulang</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Barang</th>
                        <th>Kelompok</th>
                        <th class="num">Stok</th>
                        <th>Status</th>
                        <th>Batas minimum</th>
                        <th>Diperbarui</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="{{ $item->is_active ? '' : 'inactive' }}">
                            <td>{{ $item->code }}</td>
                            <td>
                                <div class="name">{{ $item->name }}</div>
                                <div class="sub">{{ $item->category }}</div>
                            </td>
                            <td>{{ $item->typeLabel() }}</td>
                            <td class="num"><strong>@qty($item->quantity)</strong> {{ $item->unit }}</td>
                            <td style="min-width:130px">
                                @if ($item->is_active)
                                    @include('partials.stock-status', ['item' => $item])
                                @else
                                    <span class="chip chip-off">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('owner.stok.min', $item) }}" class="inline-form">
                                    @csrf
                                    <label class="sr-only" for="min-{{ $item->id }}" style="position:absolute; left:-9999px">Batas minimum {{ $item->name }}</label>
                                    <input class="input" type="number" id="min-{{ $item->id }}" name="min_stock" min="0" step="0.01"
                                        value="{{ (float) $item->min_stock }}" required>
                                    <span class="sub">{{ $item->unit }}</span>
                                    <button type="submit" class="btn btn-ghost btn-sm">Simpan</button>
                                </form>
                            </td>
                            <td>{{ $item->updated_at->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Tidak ada barang yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
