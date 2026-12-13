<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses ditolak - DKRIUK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/staff.css') }}">
</head>

<body>
    <main class="deny">
        <div>
            <div class="code">403</div>
            <h1>Halaman ini bukan untuk role kamu</h1>
            <p>{{ $exception->getMessage() ?: 'Kamu tidak punya izin membuka halaman ini.' }}</p>

            @auth
                <a class="btn btn-primary" href="{{ auth()->user()->homeRoute() }}">Ke halaman saya</a>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Login pegawai</a>
            @endauth
        </div>
    </main>
</body>

</html>
