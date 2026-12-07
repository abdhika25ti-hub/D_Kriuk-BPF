<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - DKRIUK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/staff.css') }}">
    @stack('head')
</head>

@php
    $user = auth()->user();

    $navs = [
        'owner' => [
            ['owner.dashboard', 'Dashboard', 'owner.dashboard'],
            ['owner.stok', 'Monitoring stok', 'owner.stok*'],
            ['owner.transaksi', 'Transaksi', 'owner.transaksi*'],
            ['owner.laporan', 'Laporan', 'owner.laporan*'],
            ['owner.pegawai.index', 'Pegawai', 'owner.pegawai.*'],
        ],
        'dapur' => [
            ['dapur.dashboard', 'Dashboard', 'dapur.dashboard'],
            ['dapur.ayam', 'Ayam matang', 'dapur.ayam*'],
            ['dapur.bahan.index', 'Bahan baku', 'dapur.bahan.*'],
            ['dapur.perlengkapan.index', 'Perlengkapan', 'dapur.perlengkapan.*'],
            ['dapur.masuk', 'Barang masuk', 'dapur.masuk*'],
            ['dapur.keluar', 'Barang keluar', 'dapur.keluar*'],
            ['dapur.riwayat', 'Riwayat stok', 'dapur.riwayat*'],
        ],
    ][$user->role] ?? [];
@endphp

<body>

    <header class="topbar">
        <a href="{{ $user->homeRoute() }}" class="brand" aria-label="DKRIUK, beranda {{ $user->roleLabel() }}">
            <b>DKRIUK</b>
            <small>FRIED CHICKEN</small>
        </a>

        <div class="user-box">
            <div class="who">
                <b>{{ $user->name }}</b>
                <span>{{ $user->roleLabel() }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">Keluar</button>
            </form>
        </div>
    </header>
    <div class="crust" aria-hidden="true"></div>

    <nav class="tabs" aria-label="Menu {{ $user->roleLabel() }}">
        @foreach ($navs as [$route, $label, $pattern])
            <a href="{{ route($route) }}" @if (request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>

    <main class="page">
        @if (session('success'))
            <div class="flash success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="flash error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="{{ asset('js/staff.js') }}" defer></script>
    @stack('scripts')
</body>

</html>
