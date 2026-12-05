# Sistem Informasi Kasir Halwa Bakery

Aplikasi kasir berbasis web untuk membantu pencatatan transaksi, pengelolaan kategori dan produk, pemantauan stok, serta laporan penjualan.

## Teknologi
- PHP 8.3+
- Laravel 13
- MySQL 8+
- Blade dan Bootstrap 5 (CDN)

> Paket ini berisi source code aplikasi Laravel. Folder `vendor/` tidak disertakan karena dibuat melalui Composer saat instalasi. File konfigurasi dasar Laravel disertakan dalam paket.

## Fitur yang tersedia
- Login dan logout
- Hak akses `owner` dan `cashier`
- Dashboard ringkasan penjualan
- CRUD kategori
- CRUD produk dan stok
- Transaksi kasir dengan beberapa item
- Pengurangan stok otomatis ketika transaksi berhasil
- Riwayat transaksi dan detail struk
- Laporan penjualan berdasarkan rentang tanggal

## Persyaratan
- PHP 8.3 atau lebih baru
- Composer
- MySQL 8 atau MariaDB yang kompatibel
- Ekstensi PHP umum untuk Laravel: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`

## Cara instalasi di Windows (Laragon)
1. Ekstrak ZIP ke `C:\laragon\www\halwa_bakery`.
2. Buka Terminal/CMD pada folder tersebut.
3. Jalankan:
   ```bash
   composer install
   ```
4. Salin `.env.example` menjadi `.env`.
5. Buat database MySQL bernama `db_halwa_bakery`.
6. Sesuaikan konfigurasi database pada `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_halwa_bakery
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
8. Buka `http://127.0.0.1:8000`.

## Akun demo
Seeder membuat dua akun:
- Owner: `owner@halwa.test` / `password`
- Kasir: `kasir@halwa.test` / `password`

Ganti kata sandi demo sebelum aplikasi dipakai sungguhan.

## Catatan penggunaan
- Halaman kategori, produk, dan laporan hanya dapat diakses oleh owner.
- Kasir dapat membuka dashboard, melakukan transaksi, dan melihat riwayat transaksi.
- Stok diperiksa ulang dan dikurangi di dalam database transaction untuk mencegah stok minus akibat transaksi bersamaan.
- Ini merupakan versi awal untuk pengembangan dan pengujian. Lakukan pengujian menyeluruh sebelum digunakan dalam operasional toko.
- Tampilan Bootstrap menggunakan CDN sehingga memerlukan koneksi internet saat membuka halaman.

## Struktur penting
```text
app/
  Http/Controllers/
  Http/Middleware/
  Models/
bootstrap/app.php
database/
  migrations/
  seeders/
resources/views/
routes/web.php
```
