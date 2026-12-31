# AZNABLE STORE

Toko online sederhana berbasis Laravel 12, dibuat sebagai proyek latihan mata kuliah **Pemrograman Web Enterprise (PWE)**.

Proyek ini mengikuti buku *Practical Laravel: Develop clean MVC web applications* (Daniel Correa & Paola Vallejo, 2022) dari **Chapter 1 sampai Chapter 28**. Buku menggunakan Laravel 9, sedangkan proyek ini menggunakan Laravel 12.

> Seluruh produk dan harga di aplikasi ini hanya data latihan.

## Fitur

**Pengunjung**

- Melihat halaman Home, About, daftar produk, dan detail produk
- Menambahkan produk ke keranjang dan mengosongkan keranjang
- Register dan login

**Pengguna yang sudah login**

- Membeli produk di keranjang menggunakan saldo akun
- Melihat riwayat pesanan di halaman My Orders

**Admin**

- Menambah, mengubah, dan menghapus produk beserta gambarnya

## Teknologi

| Modul | Versi |
| --- | --- |
| Laravel Framework | 12.69.2 |
| PHP | 8.2.12 |
| Composer | 2.10.3 |
| Database | MySQL / MariaDB |
| Tampilan | Blade dan Bootstrap |

## Instalasi

Pastikan PHP 8.2 atau lebih baru, Composer, dan MySQL/MariaDB sudah terpasang dan berjalan.

1. Clone repository, lalu masuk ke foldernya.

   ```bash
   git clone https://github.com/USERNAME/NAMA-REPO.git
   cd NAMA-REPO
   ```

2. Pasang dependensi.

   ```bash
   composer install
   ```

3. Salin file `.env.example` menjadi `.env`, lalu buat application key.

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Di Command Prompt Windows, gunakan `copy .env.example .env`.

4. Buat database kosong bernama `ol_store` di phpMyAdmin, lalu sesuaikan `.env`.

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ol_store
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Buat tabel database dan tautan ke folder gambar produk.

   ```bash
   php artisan migrate
   php artisan storage:link
   ```

6. Jalankan aplikasi, lalu buka <http://127.0.0.1:8000>.

   ```bash
   php artisan serve
   ```

## Membuat Akun Admin

Akun dari halaman Register selalu memiliki role `client`. Untuk menjadikannya admin:

1. Daftar akun melalui halaman Register.
2. Buka tabel `users` di phpMyAdmin.
3. Ubah kolom `role` pada akun tersebut dari `client` menjadi `admin`.
4. Login, lalu buka `/admin`.

Database awal belum berisi produk. Tambahkan produk melalui `/admin/products`.

## Daftar Halaman

| Halaman | URL | Akses |
| --- | --- | --- |
| Home | `/` | Semua |
| About | `/about` | Semua |
| Daftar produk | `/products` | Semua |
| Detail produk | `/products/{id}` | Semua |
| Keranjang | `/cart` | Semua |
| Login | `/login` | Belum login |
| Register | `/register` | Belum login |
| My Orders | `/my-account/orders` | Sudah login |
| Panel admin | `/admin` | Admin |
| Kelola produk | `/admin/products` | Admin |

## Progres Latihan

- [x] Chapter 1–8: Instalasi, konsep MVC, layout, halaman Home dan About
- [x] Chapter 9–14: Database MySQL, migration, model, dan daftar produk
- [x] Chapter 15–20: Panel admin, CRUD produk, gambar, dan validasi
- [x] Chapter 21–23: Login, register, dan pembatasan akses admin
- [x] Chapter 24–28: Session, keranjang, pembelian, dan halaman pesanan

Chapter 29–30 tentang deployment ke cloud tidak dikerjakan.

## Referensi

Correa, D., & Vallejo, P. (2022). *Practical Laravel: Develop clean MVC web applications*.

## Pembuat

**Dava Ibnu Parsya**
Proyek latihan mata kuliah Pemrograman Web Enterprise
