// DATA MENU AYAM
const menuAyam = [
    { nama: "Ayam Original", gambar: "original.png", harga1: 8000, harga2: 10000 },
    { nama: "Ayam Hot", gambar: "hot.png", harga1: 8000, harga2: 10000 },
    { nama: "Ayam Saus Dkribho", gambar: "dkribo.png", harga1: 12500, harga2: 14500 },
    { nama: "Ayam Keju", gambar: "keju.png", harga1: 12000, harga2: 14000 },
    { nama: "Ayam Drakor", gambar: "drakor.png", harga1: 12000, harga2: 14000 },
    { nama: "Ayam Asam Manis Pedas", gambar: "asammanis.png", harga1: 12000, harga2: 14000 },
    { nama: "Ayam Geprek", gambar: "geprek.png", harga1: 13000, harga2: 15000 },
    { nama: "Ayam Mozarella", gambar: "mozarella.png", harga1: 13500, harga2: 15500 },
    { nama: "Ayam Geprek Mozarella", gambar: "geprek mozarella.png", harga1: 17000, harga2: 19000 },
    { nama: "Ayam Blackpepper", gambar: "blackpepper.png", harga1: 12000, harga2: 14000 },
    { nama: "Ayam Geprek Keju", gambar: "geprek keju.png", harga1: 14000, harga2: 16000 },
    { nama: "Ayam Dkribho Keju", gambar: "dkribo keju.png", harga1: 13500, harga2: 15500 }
];

// DATA NASI DAN MINUMAN
const menuTambahan = [
    { nama: "Nasi Putih", gambar: "nasi.png", harga: 4000 },
    { nama: "Teh Es", gambar: "teh merah.png", harga: 5000 },
    { nama: "Teh Hijau", gambar: "teh ijo.png", harga: 5000 }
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
            harga = jenis === "bawah"
                ? menuAyam[index].harga1
                : menuAyam[index].harga2;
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

    return { jumlah, total };
}

// BUKA KERANJANG
function bukaKeranjang() {
    const { jumlah } = hitungTotal();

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
            varian = jenis === "bawah"
                ? "Paha Bawah / Sayap"
                : "Paha Atas / Dada";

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
    const { jumlah } = hitungTotal();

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

    const items = Object.entries(keranjang).map(([id, qty]) => {
        const [kategori, index, jenis] = id.split("-");

        let menu, varian, harga;

        if (kategori === "ayam") {
            menu = menuAyam[Number(index)];

            varian = jenis === "bawah"
                ? "Paha Bawah / Sayap"
                : "Paha Atas / Dada";

            harga = jenis === "bawah"
                ? menu.harga1
                : menu.harga2;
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
            throw new Error(hasil.message || "Pesanan gagal disimpan.");
        }

        document.getElementById("orderNumber").innerText = hasil.order_code;

        document.getElementById("successMessage").innerText =
            metode === "Tunai"
                ? "Silakan datang ke kasir untuk melakukan pembayaran dan konfirmasi pesanan."
                : "Silakan tunjukkan bukti transaksi QRIS kepada kasir untuk verifikasi pembayaran.";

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
