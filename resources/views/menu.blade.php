
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu - DKRIUK Fried Chicken</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f4f6;
            color: #222;
            padding-bottom: 100px;
        }

        header {
            background: #a90000;
            color: white;
            padding: 20px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h1 {
            color: #ffcf35;
            font-size: 27px;
            font-weight: 900;
        }

        .logo p {
            font-size: 11px;
            letter-spacing: 2px;
        }

        .back-button {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 35px 25px;
        }

        .section-title {
            margin-bottom: 25px;
        }

        .section-title h2 {
            font-size: 28px;
            color: #a90000;
            margin-bottom: 8px;
        }

        .section-title p {
            color: #777;
        }

        .category-title {
            font-size: 21px;
            color: #a90000;
            margin: 30px 0 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e5e5e5;
        }

        .menu-wrapper {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            padding: 5px 3px 20px;
        }

        .menu-card {
            background: white;
            width: 100%;
            border: 1px solid #e1e1e1;
            border-radius: 15px;
            overflow: hidden;
        }

        .menu-card:hover {
            transform: none;
            box-shadow: none;
        }

        .image-box {
            width: 100%;
            height: 245px;
            padding: 12px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .menu-info {
            padding: 15px 18px 20px;
        }

        .category {
            color: #888;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .menu-info h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #222;
        }

        .variant {
            border-top: 1px solid #eee;
            padding: 12px 0;
        }

        .variant-name {
            font-size: 13px;
            color: #666;
        }

        .variant-price {
            font-size: 17px;
            font-weight: bold;
            color: #a90000;
            margin: 6px 0 10px;
        }

        .quantity {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .quantity button {
            width: 30px;
            height: 30px;
            border: none;
            border-radius: 6px;
            background: #a90000;
            color: white;
            font-size: 19px;
            cursor: pointer;
        }

        .quantity span {
            font-weight: bold;
        }

        .cart-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            box-shadow: 0 -3px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }

        .cart-total strong {
            color: #a90000;
            font-size: 19px;
        }

        .primary-button {
            background: #a90000;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 200;
            overflow-y: auto;
            padding: 30px 15px;
        }

        .modal-content {
            background: white;
            max-width: 650px;
            margin: 20px auto;
            border-radius: 15px;
            padding: 25px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            color: #a90000;
        }

        .close-button {
            border: none;
            background: none;
            font-size: 28px;
            cursor: pointer;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .cart-item small {
            color: #777;
        }

        .cart-item button {
            border: none;
            background: #a90000;
            color: white;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
        }

        .cart-summary {
            display: flex;
            justify-content: space-between;
            padding: 20px 0;
            font-size: 19px;
            font-weight: bold;
        }

        .checkout-section {
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .checkout-section h3 {
            margin-bottom: 12px;
        }

        .checkout-section label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .checkout-section select {
            width: 100%;
            padding: 13px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .payment-info {
            display: none;
            background: #fff5f5;
            border: 1px solid #f0cccc;
            padding: 18px;
            border-radius: 10px;
            margin: 10px 0 20px;
            text-align: center;
        }

        .payment-info p {
            line-height: 1.6;
            font-size: 14px;
        }

        .qris-image {
            width: 220px;
            height: 220px;
            object-fit: contain;
            margin: 15px auto;
            display: block;
        }

        .total-checkout {
            color: #a90000;
            font-size: 22px;
            font-weight: bold;
            margin: 15px 0;
        }

        .success-content {
            text-align: center;
            padding: 20px;
        }

        .success-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .order-number {
            background: #fff3e5;
            padding: 15px;
            border-radius: 10px;
            margin: 20px 0;
        }

        @media(max-width: 900px) {
            .menu-wrapper {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 600px) {
            .menu-wrapper {
                grid-template-columns: 1fr;
            }

            .image-box {
                height: 250px;
            }

            .cart-bar {
                padding: 13px 18px;
            }

            .container {
                padding: 25px 15px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">
            <h1>DKRIUK</h1>
            <p>FRIED CHICKEN</p>
        </div>

        <a href="/home" class="back-button">← Kembali</a>
    </header>

    <div class="container">

        <div class="section-title">
            <h2>Menu Favorit DKRIUK</h2>
            <p>Pilih menu favoritmu dan nikmati kelezatannya!</p>
        </div>

        <h3 class="category-title">🍗 Menu Ayam</h3>
        <div class="menu-wrapper" id="menuAyam"></div>

        <h3 class="category-title">🍚 Nasi & Minuman</h3>
        <div class="menu-wrapper" id="menuTambahan"></div>

    </div>

    <div class="cart-bar">
        <div class="cart-total">
            <span id="totalItem">0 Item</span><br>
            <strong id="totalHarga">Rp0</strong>
        </div>

        <button class="primary-button" onclick="bukaKeranjang()">
            Lihat Keranjang →
        </button>
    </div>

    <!-- MODAL KERANJANG DAN CHECKOUT -->
    <div class="modal" id="cartModal">
        <div class="modal-content">

            <div class="modal-header">
                <h2>Keranjang Belanja</h2>
                <button class="close-button" onclick="tutupKeranjang()">×</button>
            </div>

            <div id="cartItems"></div>

            <div class="cart-summary">
                <span>Total</span>
                <span id="cartTotal">Rp0</span>
            </div>

            <div class="checkout-section">

                <h3>Checkout Pesanan</h3>

                <label for="customerName">Nama Pelanggan</label>

                <input type="text" id="customerName" placeholder="Masukkan nama pelanggan" maxlength="100" required
                    style="width:100%; padding:13px; border:1px solid #ccc;
    border-radius:8px; font-size:15px; margin-bottom:15px;">

                <label for="paymentMethod">Metode Pembayaran</label>

                <select id="paymentMethod" onchange="tampilkanPembayaran()">
                    <option value="">-- Pilih Metode Pembayaran --</option>
                    <option value="Tunai">Tunai</option>
                    <option value="QRIS">QRIS</option>
                </select>

                <div class="payment-info" id="cashInfo">
                    <h3>💵 Pembayaran Tunai</h3>
                    <p>
                        Silakan datang ke kasir untuk melakukan pembayaran
                        dan konfirmasi pesanan.
                    </p>
                </div>

                <div class="payment-info" id="qrisInfo">
                    <h3>📱 Pembayaran QRIS</h3>

                    <img src="/images/qris.png" alt="QRIS Toko DKRIUK" class="qris-image"
                        onerror="this.style.display='none'">

                    <p>
                        Silakan scan QRIS di atas untuk melakukan pembayaran.
                        Setelah berhasil, tunjukkan bukti transaksi kepada kasir
                        untuk verifikasi pembayaran.
                    </p>
                </div>

                <div class="total-checkout" id="checkoutTotal">
                    Total: Rp0
                </div>

                <button class="primary-button" style="width:100%" onclick="konfirmasiPesanan()">
                    Konfirmasi Pesanan
                </button>

            </div>
        </div>
    </div>

    <!-- MODAL PESANAN BERHASIL -->
    <div class="modal" id="successModal">
        <div class="modal-content success-content">

            <div class="success-icon">✅</div>

            <h2>Pesanan Berhasil!</h2>

            <p>Pesanan kamu sudah dicatat.</p>

            <div class="order-number">
                <small>Nomor Pesanan</small>
                <h1 id="orderNumber">DK001</h1>
            </div>

            <p id="successMessage"></p>

            <br>

            <button class="primary-button" onclick="kembaliKeMenu()">
                Kembali ke Menu
            </button>

        </div>
    </div>

    <script>
        // DATA MENU AYAM
        const menuAyam = [{
                nama: "Ayam Original",
                gambar: "original.png",
                harga1: 8000,
                harga2: 10000
            },
            {
                nama: "Ayam Hot",
                gambar: "hot.png",
                harga1: 8000,
                harga2: 10000
            },
            {
                nama: "Ayam Saus Dkribho",
                gambar: "dkribo.png",
                harga1: 12500,
                harga2: 14500
            },
            {
                nama: "Ayam Keju",
                gambar: "keju.png",
                harga1: 12000,
                harga2: 14000
            },
            {
                nama: "Ayam Drakor",
                gambar: "drakor.png",
                harga1: 12000,
                harga2: 14000
            },
            {
                nama: "Ayam Asam Manis Pedas",
                gambar: "asammanis.png",
                harga1: 12000,
                harga2: 14000
            },
            {
                nama: "Ayam Geprek",
                gambar: "geprek.png",
                harga1: 13000,
                harga2: 15000
            },
            {
                nama: "Ayam Mozarella",
                gambar: "mozarella.png",
                harga1: 13500,
                harga2: 15500
            },
            {
                nama: "Ayam Geprek Mozarella",
                gambar: "geprek mozarella.png",
                harga1: 17000,
                harga2: 19000
            },
            {
                nama: "Ayam Blackpepper",
                gambar: "blackpepper.png",
                harga1: 12000,
                harga2: 14000
            },
            {
                nama: "Ayam Geprek Keju",
                gambar: "geprek keju.png",
                harga1: 14000,
                harga2: 16000
            },
            {
                nama: "Ayam Dkribho Keju",
                gambar: "dkribo keju.png",
                harga1: 13500,
                harga2: 15500
            }
        ];

        // DATA NASI DAN MINUMAN
        const menuTambahan = [{
                nama: "Nasi Putih",
                gambar: "nasi.png",
                harga: 4000
            },
            {
                nama: "Teh Es",
                gambar: "teh merah.png",
                harga: 5000
            },
            {
                nama: "Teh Hijau",
                gambar: "teh ijo.png",
                harga: 5000
            }
        ];

        // KERANJANG
        let keranjang = JSON.parse(localStorage.getItem("dkriuk_cart") || "{}");

        function rupiah(angka) {
            return "Rp" + angka.toLocaleString("id-ID");
        }

        function simpanKeranjang() {
            localStorage.setItem("dkriuk_cart", JSON.stringify(keranjang));
        }

        // TAMPILKAN MENU AYAM
        function tampilkanMenuAyam() {
            const grid = document.getElementById("menuAyam");

            grid.innerHTML = menuAyam.map((menu, index) => `
        <div class="menu-card">
            <div class="image-box">
                <img src="/images/${encodeURIComponent(menu.gambar)}" alt="${menu.nama}">
            </div>

            <div class="menu-info">
                <div class="category">Ayam</div>
                <h3>${menu.nama}</h3>

                ${buatVarian(index, "bawah", "Paha Bawah / Sayap", menu.harga1)}

                ${buatVarian(index, "atas", "Paha Atas / Dada", menu.harga2)}
            </div>
        </div>
    `).join("");
        }

        function buatVarian(index, jenis, nama, harga) {
            const id = `ayam-${index}-${jenis}`;
            const jumlah = keranjang[id] || 0;

            return `
        <div class="variant">
            <div class="variant-name">${nama}</div>
            <div class="variant-price">${rupiah(harga)}</div>

            <div class="quantity">
                <button onclick="ubahJumlah('${id}', -1)">−</button>
                <span id="${id}">${jumlah}</span>
                <button onclick="ubahJumlah('${id}', 1)">+</button>
            </div>
        </div>
    `;
        }

        // TAMPILKAN NASI DAN MINUMAN
        function tampilkanMenuTambahan() {
            const grid = document.getElementById("menuTambahan");

            grid.innerHTML = menuTambahan.map((menu, index) => {
                const id = `tambahan-${index}`;
                const jumlah = keranjang[id] || 0;

                return `
            <div class="menu-card">
                <div class="image-box">
                    <img src="/images/${encodeURIComponent(menu.gambar)}" alt="${menu.nama}">
                </div>

                <div class="menu-info">
                    <div class="category">Pelengkap</div>
                    <h3>${menu.nama}</h3>

                    <div class="variant">
                        <div class="variant-name">Harga</div>
                        <div class="variant-price">${rupiah(menu.harga)}</div>

                        <div class="quantity">
                            <button onclick="ubahJumlah('${id}', -1)">−</button>
                            <span id="${id}">${jumlah}</span>
                            <button onclick="ubahJumlah('${id}', 1)">+</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
            }).join("");
        }

        // UBAH JUMLAH
        function ubahJumlah(id, perubahan) {
            keranjang[id] = Math.max(0, (keranjang[id] || 0) + perubahan);

            if (keranjang[id] === 0) {
                delete keranjang[id];
            }

            simpanKeranjang();

            tampilkanMenuAyam();
            tampilkanMenuTambahan();
            hitungTotal();
        }

        // HITUNG TOTAL
        function hitungTotal() {
            let jumlah = 0;
            let total = 0;

            Object.entries(keranjang).forEach(([id, qty]) => {
                const [kategori, index, jenis] = id.split("-");

                let harga;

                if (kategori === "ayam") {
                    harga = jenis === "bawah" ?
                        menuAyam[index].harga1 :
                        menuAyam[index].harga2;
                } else {
                    harga = menuTambahan[index].harga;
                }

                jumlah += qty;
                total += qty * harga;
            });

            document.getElementById("totalItem").innerText = jumlah + " Item";
            document.getElementById("totalHarga").innerText = rupiah(total);

            document.getElementById("cartTotal").innerText = rupiah(total);
            document.getElementById("checkoutTotal").innerText = "Total: " + rupiah(total);

            return {
                jumlah,
                total
            };
        }

        // BUKA KERANJANG
        function bukaKeranjang() {
            const {
                jumlah
            } = hitungTotal();

            if (jumlah === 0) {
                alert("Silakan pilih menu terlebih dahulu!");
                return;
            }

            tampilkanIsiKeranjang();

            document.getElementById("cartModal").style.display = "block";
        }

        function tutupKeranjang() {
            document.getElementById("cartModal").style.display = "none";
        }

        // TAMPILKAN ISI KERANJANG
        function tampilkanIsiKeranjang() {
            const area = document.getElementById("cartItems");
            let html = "";

            Object.entries(keranjang).forEach(([id, qty]) => {
                const [kategori, index, jenis] = id.split("-");

                let menu, varian, harga;

                if (kategori === "ayam") {
                    menu = menuAyam[index];
                    varian = jenis === "bawah" ? "Paha Bawah / Sayap" : "Paha Atas / Dada";
                    harga = jenis === "bawah" ? menu.harga1 : menu.harga2;
                } else {
                    menu = menuTambahan[index];
                    varian = "Satuan";
                    harga = menu.harga;
                }

                html += `
            <div class="cart-item">
                <div>
                    <strong>${menu.nama}</strong><br>
                    <small>${varian} × ${qty}</small><br>
                    <strong>${rupiah(harga * qty)}</strong>
                </div>

                <div>
                    <button onclick="ubahJumlah('${id}', -1)">−</button>
                    <span>${qty}</span>
                    <button onclick="ubahJumlah('${id}', 1)">+</button>
                </div>
            </div>
        `;
            });

            area.innerHTML = html;
        }

        // PILIH METODE PEMBAYARAN
        function tampilkanPembayaran() {
            const metode = document.getElementById("paymentMethod").value;

            document.getElementById("cashInfo").style.display =
                metode === "Tunai" ? "block" : "none";

            document.getElementById("qrisInfo").style.display =
                metode === "QRIS" ? "block" : "none";
        }

        // KONFIRMASI PESANAN
        async function konfirmasiPesanan() {
            const metode = document.getElementById("paymentMethod").value;
            const nama = document.getElementById("customerName").value.trim();
            const {
                jumlah,
                total
            } = hitungTotal();

            if (jumlah === 0) {
                alert("Keranjang masih kosong!");
                return;
            }

            if (!nama) {
                alert("Silakan masukkan nama pelanggan!");
                return;
            }

            if (!metode) {
                alert("Silakan pilih metode pembayaran!");
                return;
            }

            // Ubah isi keranjang menjadi format yang diterima Laravel
            const items = Object.entries(keranjang).map(([id, qty]) => {
                const [kategori, index, jenis] = id.split("-");

                let menu, varian, harga;

                if (kategori === "ayam") {
                    menu = menuAyam[Number(index)];
                    varian = jenis === "bawah" ?
                        "Paha Bawah / Sayap" :
                        "Paha Atas / Dada";

                    harga = jenis === "bawah" ?
                        menu.harga1 :
                        menu.harga2;
                } else {
                    menu = menuTambahan[Number(index)];
                    varian = "Satuan";
                    harga = menu.harga;
                }

                return {
                    product_name: menu.nama,
                    variant: varian,
                    quantity: qty,
                    unit_price: harga
                };
            });

            try {
                const response = await fetch("/orders", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify({
                        customer_name: nama,
                        payment_method: metode,
                        items: items
                    })
                });

                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(
                        hasil.message || "Pesanan gagal disimpan."
                    );
                }

                // Tampilkan nomor pesanan dari database
                document.getElementById("orderNumber").innerText =
                    hasil.order_code;

                document.getElementById("successMessage").innerText =
                    metode === "Tunai" ?
                    "Silakan datang ke kasir untuk melakukan pembayaran dan konfirmasi pesanan." :
                    "Silakan tunjukkan bukti transaksi QRIS kepada kasir untuk verifikasi pembayaran.";

                // Kosongkan keranjang setelah berhasil disimpan
                keranjang = {};
                simpanKeranjang();

                document.getElementById("customerName").value = "";
                document.getElementById("paymentMethod").value = "";

                tutupKeranjang();

                document.getElementById("successModal").style.display = "block";

                tampilkanPembayaran();
                tampilkanMenuAyam();
                tampilkanMenuTambahan();
                hitungTotal();

            } catch (error) {
                alert(error.message);
            }
        }



            // KEMBALI KE MENU
            function kembaliKeMenu() {
                document.getElementById("successModal").style.display = "none";
                document.getElementById("paymentMethod").value = "";
                tampilkanPembayaran();
            }

            // JALANKAN
            tampilkanMenuAyam();
            tampilkanMenuTambahan();
            hitungTotal();
    </script>

</body>

</html>
