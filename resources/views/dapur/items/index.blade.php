@extends('layouts.staff')
@section('title', $meta['title'])

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $meta['title'] }}</h1>
            <p>Daftar {{ $meta['noun'] }}. Ubah jumlah stok lewat catatan barang masuk dan keluar supaya riwayatnya tersimpan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('dapur.'.$meta['slug'].'.create') }}" class="btn btn-primary">Tambah {{ $meta['noun'] }}</a>
        </div>
    </div>

    <section class="card">
        <form method="GET" class="filters no-print">
            <div class="field grow">
                <label for="q">Cari</label>
                <input class="input" type="search" id="q" name="q" value="{{ request('q') }}" placeholder="Nama, ID, atau kategori">
            </div>

            <div class="field">
                <label for="kategori">Kategori</label>
                <select class="input" id="kategori" name="kategori">
                    <option value="">Semua</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('kategori') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="status">Status</label>
                <select class="input" id="status" name="status">
                    <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
                    <option value="semua" @selected($status === 'semua')>Semua</option>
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
                <a class="btn btn-ghost" href="{{ route('dapur.'.$meta['slug'].'.index') }}">Atur ulang</a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th class="num">Stok</th>
                        <th>Status</th>
                        <th class="num">Batas minimum</th>
                        <th>Diperbarui</th>
                        <th></th>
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
                            <td class="num"><strong>@qty($item->quantity)</strong> {{ $item->unit }}</td>
                            <td style="min-width:130px">
                                @if ($item->is_active)
                                    @include('partials.stock-status', ['item' => $item])
                                @else
                                    <span class="chip chip-off">Nonaktif</span>
                                @endif
                            </td>
                            <td class="num">@qty($item->min_stock) {{ $item->unit }}</td>
                            <td>{{ $item->updated_at->translatedFormat('d M Y') }}<div class="sub">{{ $item->updated_at->format('H:i') }}</div></td>
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap; justify-content:flex-end">
                                    @if ($item->is_active)
                                        <a class="btn btn-ghost btn-sm" href="{{ route('dapur.masuk', ['item' => $item->id]) }}">Masuk</a>
                                        <a class="btn btn-ghost btn-sm" href="{{ route('dapur.keluar', ['item' => $item->id]) }}">Keluar</a>
                                    @endif
                                    <a class="btn btn-ghost btn-sm" href="{{ route('dapur.'.$meta['slug'].'.edit', $item) }}">Edit</a>

                                    <form method="POST" action="{{ route('dapur.'.$meta['slug'].'.toggle', $item) }}"
                                        @if ($item->is_active) data-confirm="Nonaktifkan {{ $item->name }}? Riwayat stoknya tetap tersimpan." @endif>
                                        @csrf
                                        <button type="submit" class="btn btn-danger-ghost btn-sm">
                                            {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty">Belum ada data yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </section>
@endsection
