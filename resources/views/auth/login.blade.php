<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pegawai - DKRIUK</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/staff.css') }}">
</head>

<body>
    <div class="login-wrap">

        <section class="login-side">
            <a href="{{ route('home') }}" class="brand" aria-label="Kembali ke beranda DKRIUK">
                <b>DKRIUK</b>
                <small>FRIED CHICKEN</small>
            </a>

            <div>
                <p class="big">Dapur<span>siap.</span>Kasir<span>siap.</span></p>
                <p>Halaman ini khusus pegawai DKRIUK: kasir, petugas dapur, dan owner.</p>
            </div>
        </section>

        <section class="login-main">
            <div class="login-card">
                <h1>Login pegawai</h1>
                <p class="lead">Masuk dengan username atau email akunmu.</p>

                @if (session('status'))
                    <div class="flash success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->has('login'))
                    <div class="flash error" role="alert">{{ $errors->first('login') }}</div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="form" novalidate>
                    @csrf

                    <div class="field">
                        <label for="login">Username atau email</label>
                        <input class="input" type="text" id="login" name="login" value="{{ old('login') }}"
                            autocomplete="username" autofocus required>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input class="input" type="password" id="password" name="password"
                            autocomplete="current-password" required>
                        @error('password') <div class="error">{{ $message }}</div> @enderror
                    </div>

                    <label class="check">
                        <input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn btn-primary">Masuk</button>
                </form>

                <a class="back" href="{{ route('home') }}">Kembali ke beranda</a>
            </div>
        </section>

    </div>
    <script src="{{ asset('js/staff.js') }}" defer></script>
</body>

</html>
