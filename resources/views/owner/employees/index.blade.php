@extends('layouts.staff')
@section('title', 'Pegawai')

@section('content')
    <div class="page-head">
        <div>
            <h1>Akun pegawai</h1>
            <p>Akun tidak dihapus supaya riwayat transaksi dan stok tetap utuh. Akun yang tidak dipakai cukup dinonaktifkan.</p>
        </div>
        <div class="actions">
            <a href="{{ route('owner.pegawai.create') }}" class="btn btn-primary">Tambah pegawai</a>
        </div>
    </div>

    <section class="card">
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach ($employees as $e)
                        <tr class="{{ $e->is_active ? '' : 'inactive' }}">
                            <td class="name">{{ $e->name }} @if ($e->is(auth()->user())) <span class="chip chip-info">Kamu</span> @endif</td>
                            <td>{{ $e->username ?? '-' }}</td>
                            <td>{{ str_ends_with($e->email, '@dkriuk.local') ? '-' : $e->email }}</td>
                            <td>{{ $e->roleLabel() }}</td>
                            <td><span class="chip {{ $e->is_active ? 'chip-ok' : 'chip-off' }}">{{ $e->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <div style="display:flex; gap:6px; justify-content:flex-end; flex-wrap:wrap">
                                    <a href="{{ route('owner.pegawai.edit', $e) }}" class="btn btn-ghost btn-sm">Edit</a>

                                    <form method="POST" action="{{ route('owner.pegawai.toggle', $e) }}"
                                        @if ($e->is_active) data-confirm="Nonaktifkan akun {{ $e->name }}? Dia tidak bisa login lagi." @endif>
                                        @csrf
                                        <button type="submit" class="btn btn-danger-ghost btn-sm">{{ $e->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
