<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu - DKRIUK Fried Chicken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --red: #e51f26;
            --red-dark: #b90e15;
            --yellow: #ffdb00;
            --cream: #fffaf0;
            --line: #eadfca;
            --ink: #201b19;
            --muted: #6f6762;
            --white: #fff;
            --photo: #8f0000;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            padding-bottom: 120px;
        }

        button, input, select { font-family: inherit; }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible {
            outline: 3px solid var(--ink);
            outline-offset: 2px;
        }

        /* HEADER */

        header {
            background: var(--red);
            padding: 0 7%;
            min-height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo { line-height: .9; }

        .logo h1 {
            color: var(--yellow);
            font-family: 'Outfit', sans-serif;
            font-size: 30px;
            font-weight: 900;
            letter-spacing: -2px;
        }

        .logo p {
            color: white;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 4px;
            margin-top: 8px;
        }

        .back-button {
            color: var(--red-dark);
            background: var(--yellow);
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            padding: 10px 16px;
            border-radius: 4px;
            transition: background .2s;
        }

        .back-button:hover { background: white; }

        .crust {
            height: 18px;
            background:
                linear-gradient(135deg, var(--red) 25%, transparent 25%) -9px 0,
                linear-gradient(225deg, var(--red) 25%, transparent 25%) -9px 0;
            background-size: 18px 18px;
        }

        /* ISI */

        .container {
            max-width: 1300px;
            margin: auto;
            padding: 40px 6% 16px;
        }

        .section-title { margin-bottom: 20px; }

        .section-title h2 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(34px, 4.4vw, 52px);
            font-weight: 900;
            letter-spacing: -.05em;
            line-height: 1;
        }

        .section-title p {
            margin-top: 14px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.7;
            max-width: 460px;
        }

        .category-title {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 38px 0 20px;
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .category-title::after {
            content: "";
            flex: 1;
            height: 2px;
            background: var(--line);
        }

        .menu-wrapper {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        /* KARTU MENU */

        .menu-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-width: 0;
            box-shadow: 0 5px 18px rgba(32, 27, 25, .045);
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }

        .menu-card:hover {
            border-color: var(--red);
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(32, 27, 25, .10);
        }

        /* Foto dibuat lebih pendek agar informasi menu lebih cepat terlihat */
        .image-box {
            width: 100%;
            height: 170px;
            background: var(--photo);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            padding: 8px;
            transition: transform .25s ease;
        }

        .menu-card:hover .image-box img { transform: scale(1.035); }

        .menu-info { padding: 16px 18px 10px; }

        .category {
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .menu-info h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1.15;
            margin-bottom: 14px;
        }

        .variant {
            border-top: 1px solid var(--line);
            padding: 10px 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            column-gap: 16px;
            align-items: center;
        }

        .variant-name { font-size: 14px; color: var(--muted); grid-column: 1; }

        .variant-price {
            grid-column: 1;
            margin-top: 2px;
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: var(--red);
        }

        .quantity {
            grid-column: 2;
            grid-row: 1 / span 2;
            display: flex;
            align-items: center;
            gap: 4px;
            border: 1.5px solid var(--line);
            border-radius: 99px;
            padding: 3px;
        }

        .quantity button {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 50%;
            background: transparent;
            color: var(--ink);
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .quantity button:hover { background: var(--cream); }

        .quantity button:last-of-type { background: var(--red); color: white; }
        .quantity button:last-of-type:hover { background: var(--red-dark); }

        .quantity span {
            min-width: 28px;
            text-align: center;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        /* BAR KERANJANG */

        .cart-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: var(--ink);
            color: white;
            padding: 12px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            z-index: 100;
        }

        .cart-total span { font-size: 14px; color: #c8bdb8; }

        .cart-total strong {
            display: block;
            margin-top: 2px;
            color: var(--yellow);
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .primary-button {
            background: var(--yellow);
            color: var(--red-dark);
            border: none;
            padding: 12px 24px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 4px 0 #b39a00;
            transition: transform .15s, box-shadow .15s;
        }

        .primary-button:hover { transform: translateY(2px); box-shadow: 0 2px 0 #b39a00; }
        .primary-button:active { transform: translateY(4px); box-shadow: none; }

        /* MODAL */

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(32, 27, 25, .6);
            z-index: 200;
            overflow-y: auto;
            padding: 30px 15px;
        }

        .modal-content {
            background: var(--cream);
            max-width: 600px;
            margin: 20px auto;
            border-radius: 6px;
            padding: 24px;
            border-top: 6px solid var(--red);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .modal-header h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: -.03em;
        }

        .close-button {
            border: none;
            background: none;
            font-size: 32px;
            line-height: 1;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            color: var(--muted);
        }

        .close-button:hover { background: var(--line); color: var(--ink); }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--line);
            padding: 16px 0;
        }

        .cart-item small { color: var(--muted); }

        .cart-item button {
            border: 1.5px solid var(--line);
            background: transparent;
            color: var(--red-dark);
            font-weight: 600;
            border-radius: 99px;
            padding: 6px 14px;
            cursor: pointer;
        }

        .cart-item button:hover { background: var(--white); border-color: var(--red); }

        .cart-summary {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            padding: 22px 0;
            font-size: 16px;
            font-weight: 600;
        }

        .cart-summary span:last-child {
            font-family: 'Outfit', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--red);
        }

        .checkout-section { border-top: 2px dashed var(--line); padding-top: 24px; }

        .checkout-section h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .checkout-section label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .field {
            width: 100%;
            padding: 14px;
            background: var(--white);
            border: 1.5px solid var(--line);
            border-radius: 4px;
            font-size: 16px;
            margin-bottom: 18px;
            color: var(--ink);
        }

        .field:focus { border-color: var(--red); outline: none; box-shadow: 0 0 0 3px rgba(229, 31, 38, .15); }

        .payment-info {
            display: none;
            background: var(--white);
            border: 1px solid var(--line);
            border-left: 5px solid var(--yellow);
            padding: 18px 20px;
            border-radius: 4px;
            margin: 0 0 22px;
            text-align: left;
        }

        .payment-info h3 { font-size: 18px; margin-bottom: 8px; }
        .payment-info p { line-height: 1.7; font-size: 15px; color: var(--muted); }

        .qris-image {
            width: 190px;
            height: 190px;
            object-fit: contain;
            margin: 14px 0;
            display: block;
        }

        .total-checkout {
            font-family: 'Outfit', sans-serif;
            color: var(--red);
            font-size: 26px;
            font-weight: 800;
            margin: 4px 0 18px;
        }

        .checkout-section .primary-button {
            width: 100%;
            background: var(--red);
            color: white;
            box-shadow: 0 4px 0 var(--red-dark);
        }

        .checkout-section .primary-button:hover { box-shadow: 0 2px 0 var(--red-dark); }

        /* PESANAN BERHASIL */

        .success-content { text-align: center; padding: 30px 26px; }

        .success-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: var(--yellow);
            position: relative;
            font-size: 0;
        }

        .success-icon::after {
            content: "";
            position: absolute;
            left: 26px;
            top: 15px;
            width: 18px;
            height: 33px;
            border: solid var(--red-dark);
            border-width: 0 6px 6px 0;
            transform: rotate(45deg);
        }

        .success-content h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.03em;
        }

        .success-content p { color: var(--muted); line-height: 1.7; margin-top: 8px; }

        .order-number {
            background: var(--white);
            border: 2px dashed var(--line);
            padding: 20px;
            border-radius: 4px;
            margin: 26px 0;
        }

        .order-number small { color: var(--muted); font-size: 14px; }

        .order-number h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 44px;
            font-weight: 900;
            letter-spacing: -.04em;
            color: var(--red);
            line-height: 1.1;
        }

        .success-content .primary-button {
            margin-top: 26px;
            background: var(--red);
            color: white;
            box-shadow: 0 4px 0 var(--red-dark);
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .menu-wrapper { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .image-box { height: 170px; }
        }

        @media (max-width: 600px) {
            header { padding: 0 5%; min-height: 72px; }
            .logo h1 { font-size: 28px; }
            .logo p { font-size: 8px; letter-spacing: 3px; }
            .back-button { font-size: 12px; padding: 10px 14px; }
            .container { padding: 40px 5% 10px; }
            .menu-wrapper { grid-template-columns: 1fr; gap: 18px; }
            .image-box { height: 180px; }
            .menu-info { padding: 18px 18px 10px; }
            .cart-bar { padding: 14px 5%; }
            .primary-button { padding: 14px 20px; }
            .modal { padding: 12px 8px; }
            .modal-content { padding: 22px 18px; margin: 8px auto; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <h1>DKRIUK</h1>
            <p>FRIED CHICKEN</p>
        </div>

        <a href="/home" class="back-button">Kembali</a>
    </header>
    <div class="crust" aria-hidden="true"></div>

    <div class="container">

        <div class="section-title">
            <h2>Menu</h2>
            <p>Ayam dimasak tiap pagi. Pilih jumlahnya, lalu buka keranjang.</p>
        </div>

        <h3 class="category-title">Menu Ayam</h3>
        <div class="menu-wrapper" id="menuAyam"></div>

        <h3 class="category-title">Nasi &amp; Minuman</h3>
        <div class="menu-wrapper" id="menuTambahan"></div>

    </div>

    <div class="cart-bar">
        <div class="cart-total">
            <span id="totalItem">0 Item</span>
            <strong id="totalHarga">Rp0</strong>
        </div>

        <button class="primary-button" onclick="bukaKeranjang()">
            Lihat keranjang
        </button>
    </div>

    <!-- MODAL KERANJANG DAN CHECKOUT -->
    <div class="modal" id="cartModal">
        <div class="modal-content">

            <div class="modal-header">
                <h2>Keranjang</h2>
                <button class="close-button" onclick="tutupKeranjang()" aria-label="Tutup keranjang">×</button>
            </div>

            <div id="cartItems"></div>

            <div class="cart-summary">
                <span>Total</span>
                <span id="cartTotal">Rp0</span>
            </div>

            <div class="checkout-section">

                <h3>Data pesanan</h3>

                <label for="customerName">Nama pelanggan</label>
                <input type="text" id="customerName" class="field" placeholder="Masukkan nama pelanggan" maxlength="100" required>

                <label for="paymentMethod">Metode pembayaran</label>
                <select id="paymentMethod" class="field" onchange="tampilkanPembayaran()">
                    <option value="">Pilih metode pembayaran</option>
                    <option value="Tunai">Tunai</option>
                    <option value="QRIS">QRIS</option>
                </select>

                <div class="payment-info" id="cashInfo">
                    <h3>Pembayaran tunai</h3>
                    <p>
                        Datang ke kasir untuk membayar dan mengonfirmasi pesanan.
                    </p>
                </div>

                <div class="payment-info" id="qrisInfo">
                    <h3>Pembayaran QRIS</h3>

                    <img src="/images/qris.png" alt="QRIS Toko DKRIUK" class="qris-image"
                        onerror="this.style.display='none'">

                    <p>
                        Scan QRIS di atas untuk membayar. Setelah berhasil,
                        tunjukkan bukti transaksi ke kasir untuk verifikasi.
                    </p>
                </div>

                <div class="total-checkout" id="checkoutTotal">
                    Total: Rp0
                </div>

                <button class="primary-button" onclick="konfirmasiPesanan()">
                    Konfirmasi pesanan
                </button>

            </div>
        </div>
    </div>

    <!-- MODAL PESANAN BERHASIL -->
    <div class="modal" id="successModal">
        <div class="modal-content success-content">

            <div class="success-icon" aria-hidden="true"></div>

            <h2>Pesanan berhasil</h2>

            <p>Pesananmu sudah tercatat.</p>

            <div class="order-number">
                <small>Nomor pesanan</small>
                <h1 id="orderNumber">DK001</h1>
            </div>

            <p id="successMessage"></p>

            <button class="primary-button" onclick="kembaliKeMenu()">
                Kembali ke menu
            </button>

        </div>
    </div>

    <script src="{{ asset('js/menu.js') }}" defer></script>
</body>

</html>
