
## Warehouse Management System (Backend)
Backend untuk aplikasi Warehouse Management System (WMS) sederhana.
Dibangun menggunakan Laravel 10, API ini menyediakan layanan untuk manajemen stok, transaksi barang masuk/keluar, autentikasi user, dan dashboard monitoring stok.


## Feature

### Master Data Barang
- CRUD Barang (Tambah, Lihat, Ubah, Hapus)
- Field data: id, nama_barang, sku, stok, lokasi_rak
- Validasi agar stok tidak bisa bernilai minus

### Transaksi Barang
- Form transaksi barang masuk dan keluar
- Stok barang otomatis bertambah / berkurang
- Validasi agar stok tidak bisa minus
- Filter transaksi berdasarkan item

### Login & Role
- Admin: akses penuh CRUD barang dan transaksi
- Staff: hanya dapat menambah transaksi\
- Autentikasi menggunakan JWT / Sanctum

### Dashboard
- Grafik pergerakan stok mingguan (barang masuk/keluar)
## Tech Stack
- Laravel 10
- PHP 8.2
- MySQL
- Laravel Sanctum
- Eloquent
- JSON REST API
- Laravel Validation Rules
## How to 

Copy Repository
```bash
git clone https://github.com/firmanasgani/wms-backend.git
cd wms-backend
```

Install packages
```bash
composer install
```
Buat .env
```bash
cp .env.example .env
```
ubah konfigurasi di .env
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wms_db
DB_USERNAME=root
DB_PASSWORD=
```

Menjalankan migrasi
```bash
php artisan migrate
```

Menjalankan seed
```bash
php artisan migrate --seed
```

Jalankan aplikasi
```bash
php artisan serve
```