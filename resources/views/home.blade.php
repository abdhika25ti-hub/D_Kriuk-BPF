<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DKRIUK | Fried Chicken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --red: #e51f26;
            --red-dark: #b90e15;
            --yellow: #ffdb00;
            --cream: #fffaf0;
            --crust: #f1e4cc;
            --ink: #201b19;
            --muted: #6f6762;
            --white: #fff;
            --ok: #1f8a4c;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }

        a:focus-visible, button:focus-visible {
            outline: 3px solid var(--ink);
            outline-offset: 3px;
        }

        /* Pinggiran bergerigi, dipakai di pertemuan antar bagian */
        .crust {
            height: 18px;
            --c: var(--yellow);
            background:
                linear-gradient(135deg, var(--c) 25%, transparent 25%) -9px 0,
                linear-gradient(225deg, var(--c) 25%, transparent 25%) -9px 0;
            background-size: 18px 18px;
        }

        /* NAVBAR */

        .navbar {
            min-height: 84px;
            padding: 0 7%;
            background: var(--red);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .logo { display: flex; flex-direction: column; line-height: .9; }

        .logo-main {
            color: var(--yellow);
            font-family: 'Outfit', sans-serif;
            font-size: 35px;
            font-weight: 900;
            letter-spacing: -2px;
        }

        .logo-sub {
            color: white;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 4px;
            margin-top: 8px;
        }

        .nav-right { display: flex; align-items: center; gap: 32px; }

        .nav-caption { color: white; font-size: 14px; font-weight: 600; }

        .login-btn {
            background: var(--yellow);
            color: var(--red-dark);
            padding: 13px 22px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 800;
            transition: background .2s, transform .2s;
        }

        .login-btn:hover { background: white; transform: translateY(-2px); }

        /* HERO */

        .hero {
            max-width: 1600px;
            margin: auto;
            padding: 70px 7% 90px;
            display: grid;
            grid-template-columns: minmax(0, .95fr) minmax(0, 1.05fr);
            align-items: center;
            gap: 60px;
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(50px, 6.2vw, 92px);
            font-weight: 900;
            letter-spacing: -.055em;
            line-height: .92;
            text-transform: uppercase;
        }

        .hero-title .red { color: var(--red); display: block; }

        .hero-title .bikin-nagih {
            display: inline-block;
            white-space: nowrap;
            background: linear-gradient(var(--yellow), var(--yellow)) 0 88% / 100% .14em no-repeat;
        }

        .hero-description {
            margin-top: 30px;
            max-width: 460px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px 24px;
            margin-top: 36px;
        }

        .primary-btn {
            display: inline-flex;
            align-items: center;
            gap: 22px;
            padding: 18px 26px;
            background: var(--red);
            color: white;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 800;
            box-shadow: 0 5px 0 var(--red-dark);
            transition: transform .15s, box-shadow .15s;
        }

        .primary-btn:hover { transform: translateY(2px); box-shadow: 0 3px 0 var(--red-dark); }
        .primary-btn:active { transform: translateY(5px); box-shadow: 0 0 0 var(--red-dark); }

        .hero-note { font-size: 14px; color: var(--muted); font-weight: 600; }

        .hero-visual { position: relative; min-width: 0; padding: 0 0 26px 26px; }

        .hero-visual::before {
            content: "";
            position: absolute;
            top: -18px;
            right: -18px;
            width: 38%;
            height: 42%;
            background: var(--yellow);
        }

        /* Foto digigit di sisi kiri */
        .hero-photo {
            position: relative;
            z-index: 1;
            aspect-ratio: 5 / 4.3;
            background: var(--crust);
            overflow: hidden;
            border-radius: 4px;
            -webkit-mask:
                radial-gradient(circle at 0 16%, #0000 54px, #000 55px),
                radial-gradient(circle at 0 31%, #0000 40px, #000 41px),
                radial-gradient(circle at 0 44%, #0000 30px, #000 31px);
            -webkit-mask-composite: source-in;
            mask:
                radial-gradient(circle at 0 16%, #0000 54px, #000 55px),
                radial-gradient(circle at 0 31%, #0000 40px, #000 41px),
                radial-gradient(circle at 0 44%, #0000 30px, #000 31px);
            mask-composite: intersect;
            animation: reveal .9s cubic-bezier(.2, .8, .2, 1) both;
        }

        .hero-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .sticker {
            position: absolute;
            z-index: 2;
            left: 0;
            bottom: 0;
            background: var(--red);
            color: var(--yellow);
            font-family: 'Outfit', sans-serif;
            font-size: clamp(22px, 2.2vw, 30px);
            font-weight: 900;
            letter-spacing: -1px;
            padding: 16px 28px;
            transform: rotate(-4deg);
            box-shadow: 4px 5px 0 var(--ink);
        }

        @keyframes reveal {
            from { clip-path: inset(0 0 100% 0); }
            to   { clip-path: inset(0 0 0 0); }
        }

        /* MARQUEE */

        .marquee {
            background: var(--yellow);
            overflow: hidden;
            padding: 17px 0;
        }

        .marquee-track {
            display: flex;
            align-items: center;
            gap: 35px;
            white-space: nowrap;
            width: max-content;
            animation: move 28s linear infinite;
        }

        .marquee-item {
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            font-weight: 800;
            color: var(--red-dark);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .marquee-item span { margin-left: 35px; color: var(--red); }

        @keyframes move {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        /* DAPUR: masak sekali tiap pagi */

        .kitchen {
            max-width: 1500px;
            margin: auto;
            padding: 110px 7%;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 80px;
            align-items: center;
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(36px, 4.4vw, 60px);
            line-height: 1.04;
            font-weight: 900;
            letter-spacing: -.045em;
        }

        .kitchen p {
            margin-top: 24px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.8;
            max-width: 480px;
        }

        .screen {
            background: var(--white);
            border: 3px solid var(--ink);
            border-radius: 18px;
            padding: 26px;
            box-shadow: 10px 10px 0 var(--yellow);
        }

        .screen-head {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding-bottom: 16px;
            margin-bottom: 8px;
            border-bottom: 2px dashed #e4d9c6;
            font-weight: 700;
        }

        .screen-head small { color: var(--muted); font-weight: 500; font-size: 13px; }

        .stock-row {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 8px 16px;
            padding: 18px 0;
            border-bottom: 1px solid #f0e7d8;
        }

        .stock-row:last-of-type { border-bottom: 0; }

        .stock-name { font-family: 'Outfit', sans-serif; font-size: 22px; font-weight: 800; }

        .chip {
            align-self: center;
            font-size: 13px;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 99px;
        }

        .chip.ok   { background: #dff3e6; color: var(--ok); }
        .chip.low  { background: var(--yellow); color: #6b5400; }
        .chip.out  { background: #ece7e1; color: var(--muted); }

        .bar {
            grid-column: 1 / -1;
            height: 10px;
            background: #f0e7d8;
            border-radius: 99px;
            overflow: hidden;
        }

        .bar i { display: block; height: 100%; border-radius: 99px; background: var(--ok); }
        .stock-row.is-low .bar i { background: var(--red); }

        .stock-row.is-out .stock-name { color: #a79f98; text-decoration: line-through; text-decoration-thickness: 3px; }

        .screen-caption { margin-top: 14px; font-size: 13px; color: var(--muted); }

        /* CARA PESAN (urutan sungguhan, jadi bernomor) */

        .steps-section { background: var(--red); position: relative; overflow: hidden; }
        .steps-section .crust { --c: var(--cream); }
        .steps-section .crust.bottom { transform: scaleY(-1); }

        .steps-inner {
            max-width: 1500px;
            margin: auto;
            padding: 80px 7% 90px;
        }

        .steps-section .section-title { color: white; max-width: 700px; }

        .steps {
            list-style: none;
            margin-top: 56px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .steps li {
            padding: 0 36px 0 0;
            margin-right: 36px;
            border-right: 2px dashed rgba(255, 255, 255, .35);
        }

        .steps li:last-child { border-right: 0; margin-right: 0; padding-right: 0; }

        .step-no {
            font-family: 'Outfit', sans-serif;
            font-size: 84px;
            font-weight: 900;
            line-height: 1;
            color: var(--yellow);
            letter-spacing: -.05em;
        }

        .steps h3 {
            margin-top: 14px;
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .steps p { margin-top: 10px; color: #ffe0e0; font-size: 16px; line-height: 1.7; max-width: 320px; }

        /* CTA MENU */

        .menu-cta {
            max-width: 1500px;
            margin: auto;
            padding: 100px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .menu-cta p { margin-top: 16px; color: var(--muted); font-size: 18px; }

        .menu-btn {
            display: inline-flex;
            align-items: center;
            gap: 22px;
            background: var(--yellow);
            color: var(--red-dark);
            padding: 22px 34px;
            border-radius: 4px;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 5px 0 var(--ink);
            transition: transform .15s, box-shadow .15s;
        }

        .menu-btn:hover { transform: translateY(2px); box-shadow: 0 3px 0 var(--ink); }
        .menu-btn:active { transform: translateY(5px); box-shadow: 0 0 0 var(--ink); }

        /* FOOTER */

        .footer { background: #241a18; color: white; padding: 36px 7%; }

        .footer-inner {
            max-width: 1500px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .footer-logo {
            color: var(--yellow);
            font-family: 'Outfit', sans-serif;
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -1px;
        }

        .footer-tagline { color: #c8bdb8; font-size: 12px; margin-top: 5px; }
        .footer-copy { color: #b9aaa5; font-size: 13px; }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .hero { grid-template-columns: 1fr; gap: 56px; padding-top: 56px; }
            .kitchen { grid-template-columns: 1fr; gap: 56px; padding: 80px 7%; }
            .steps { grid-template-columns: 1fr; gap: 40px; }
            .steps li { border-right: 0; margin-right: 0; padding: 0 0 40px; border-bottom: 2px dashed rgba(255, 255, 255, .35); }
            .steps li:last-child { border-bottom: 0; padding-bottom: 0; }
        }

        @media (max-width: 600px) {
            .navbar { min-height: 72px; padding: 0 5%; }
            .logo-main { font-size: 28px; }
            .logo-sub { font-size: 8px; letter-spacing: 3px; }
            .nav-caption { display: none; }
            .login-btn { font-size: 12px; padding: 11px 14px; }
            .hero { padding: 44px 6% 60px; }
            .hero-description { font-size: 16px; }
            .hero-visual { padding-left: 14px; }
            .kitchen p, .menu-cta p { font-size: 16px; }
            .screen { padding: 18px; box-shadow: 6px 6px 0 var(--yellow); }
            .steps-inner { padding: 64px 6% 70px; }
            .step-no { font-size: 64px; }
            .menu-cta { padding: 70px 6%; }
            .menu-btn { width: 100%; justify-content: space-between; }
            .footer { padding: 30px 6%; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="/home" class="logo" aria-label="DKRIUK Fried Chicken, beranda">
            <span class="logo-main">DKRIUK</span>
            <span class="logo-sub">FRIED CHICKEN</span>
        </a>

        <div class="nav-right">
            <span class="nav-caption">Selamat datang di DKRIUK</span>
            <a href="/login" class="login-btn">Login pegawai</a>
        </div>
    </header>

    <main>

        <section class="hero">
            <div class="hero-content">
                <h1 class="hero-title">
                    Bikin
                    <span class="red">laper.</span>
                    <span class="bikin-nagih">Bikin nagih!</span>
                </h1>

                <p class="hero-description">
                    Ayam crispy dengan beberapa varian rasa. Pilih sendiri
                    di tablet, lalu ambil saat nomormu dipanggil.
                </p>

                <div class="hero-actions">
                    <a href="/menu" class="primary-btn">Jelajahi menu <span aria-hidden="true">→</span></a>
                    <span class="hero-note">Dimasak tiap pagi di gerai</span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-photo">
                    <img
                        src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=1200"
                        alt="Ayam crispy di keranjang penggorengan">
                </div>
                <span class="sticker" aria-hidden="true">DKRIUK!</span>
            </div>
        </section>

        <div class="crust" aria-hidden="true"></div>
        <section class="marquee" aria-hidden="true">
            <div class="marquee-track">
                @for ($i = 0; $i < 2; $i++)
                    <div class="marquee-item">Crispy chicken <span>✦</span></div>
                    <div class="marquee-item">Big flavour <span>✦</span></div>
                    <div class="marquee-item">Freshly prepared <span>✦</span></div>
                    <div class="marquee-item">DKRIUK fried chicken <span>✦</span></div>
                @endfor
            </div>
        </section>



        <section class="steps-section">
            <div class="crust" aria-hidden="true"></div>
            <div class="steps-inner">
                <h2 class="section-title">Pesan dalam tiga langkah.</h2>

                <ol class="steps">
                    <li>
                        <div class="step-no">1</div>
                        <h3>Pilih di tablet</h3>
                        <p>Ketuk ayam dan varian rasa yang kamu mau, lalu cek keranjangmu.</p>
                    </li>
                    <li>
                        <div class="step-no">2</div>
                        <h3>Bayar</h3>
                        <p>Pilih cara pembayaran di layar. Kasir menerima pesananmu saat itu juga.</p>
                    </li>
                    <li>
                        <div class="step-no">3</div>
                        <h3>Tunggu nomormu</h3>
                        <p>Ambil pesananmu begitu nomor antreanmu dipanggil.</p>
                    </li>
                </ol>
            </div>
            <div class="crust bottom" aria-hidden="true"></div>
        </section>

        <section class="menu-cta">
            <div>
                <h2 class="section-title">Sudah tahu mau makan apa?</h2>
                <p>Lihat semua ayam crispy dan varian rasanya.</p>
            </div>
            <a href="/menu" class="menu-btn">Lihat semua menu <span aria-hidden="true">→</span></a>
        </section>

    </main>

    <footer class="footer">
        <div class="footer-inner">
            <div>
                <div class="footer-logo">DKRIUK</div>
                <p class="footer-tagline">Fried chicken, crispy and delicious</p>
            </div>
            <p class="footer-copy">© 2026 DKRIUK Fried Chicken. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
