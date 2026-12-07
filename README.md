<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

# DKRIUK Fried Chicken Ordering System

Laravel 12 + MySQL. Customer memesan di kiosk (tanpa login), pegawai login sesuai role.

## Menjalankan

```bash
composer install
php artisan migrate
php artisan db:seed        # akun awal + data master stok (aman diulang)
php artisan serve
```

Pastikan `.env` memakai `DB_CONNECTION=mysql` dan database `dkriuk` sudah dibuat.

## Akun awal (seeder), ganti password setelah login pertama

| Role  | Username | Password    |
|-------|----------|-------------|
| Owner | owner    | owner12345  |
| Kasir | kasir    | kasir12345  |
| Dapur | dapur    | dapur12345  |

Login di `/login` (tombol "Login pegawai" di halaman home). Pegawai baru ditambah owner di menu Pegawai.

## Alur utama

1. Dapur mencatat ayam matang (`/dapur/ayam-matang`).
2. Customer memesan di `/menu`. Pesanan masuk dengan status Menunggu Pembayaran.
3. Kasir menekan Konfirmasi Pembayaran: status Lunas, stok ayam berkurang satu kali, pesanan Sedang Disiapkan.
   Jika stok ayam kurang, konfirmasi ditolak dan stok tidak pernah negatif.
4. Kasir: Pesanan Siap Diambil, lalu Selesaikan Pesanan (tidak mengurangi stok lagi).
5. Owner memantau penjualan (hanya pesanan Lunas), stok, transaksi, laporan, dan akun pegawai.

## Struktur penting

- `app/Services/StockService.php`: satu-satunya pintu perubahan stok (transaksi DB, kunci baris, tolak stok negatif, tulis riwayat).
- `app/Services/SalesReport.php`: semua angka penjualan.
- `app/Http/Middleware/EnsureRole.php`: middleware `role:owner|kasir|dapur`.
- Tabel baru: `stock_items`, `stock_movements`; kolom baru di `users`, `orders`, `order_details` (migration `2026_12_06_*`).

## Tes

```bash
php artisan test
```
