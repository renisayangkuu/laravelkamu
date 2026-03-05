# Panduan Instalasi Aplikasi Inventaris Rumah

## Status Saat Ini
File-file aplikasi sudah dibuat, namun instalasi Laravel masih dalam proses.

## Langkah Manual untuk Menyelesaikan Instalasi

### 1. Tunggu Composer Install Selesai
Proses `composer install` masih berjalan di background. Tunggu hingga selesai (bisa memakan waktu beberapa menit).

### 2. Setelah Composer Selesai, Jalankan:

```bash
# Generate application key
php artisan key:generate

# Jalankan migrasi database
php artisan migrate

# Jalankan server development
php artisan serve
```

### 3. Akses Aplikasi
Buka browser dan kunjungi: http://localhost:8000

## Alternatif: Install Laravel dari Awal

Jika proses di atas bermasalah, Anda bisa mulai dari awal:

```bash
# 1. Buat folder baru
mkdir inventaris-rumah-baru
cd inventaris-rumah-baru

# 2. Install Laravel
composer create-project laravel/laravel .

# 3. Copy file-file yang sudah dibuat:
# - app/Http/Controllers/InventoryController.php
# - app/Models/Inventory.php
# - database/migrations/2024_01_01_000000_create_inventories_table.php
# - resources/views/layouts/app.blade.php
# - resources/views/inventory/index.blade.php
# - resources/views/inventory/create.blade.php
# - resources/views/inventory/edit.blade.php
# - routes/web.php

# 4. Konfigurasi database di .env (gunakan SQLite):
DB_CONNECTION=sqlite

# 5. Buat file database
touch database/database.sqlite

# 6. Jalankan migrasi
php artisan migrate

# 7. Jalankan server
php artisan serve
```

## Fitur Aplikasi

Setelah berhasil dijalankan, Anda dapat:
- Menambah item inventaris baru
- Melihat daftar semua inventaris
- Mengedit informasi item
- Menghapus item
- Menyimpan informasi: nama, kategori, jumlah, lokasi, tanggal pembelian, harga, dan catatan

## Troubleshooting

### Error: vendor/autoload.php not found
Jalankan: `composer install`

### Error: No application encryption key
Jalankan: `php artisan key:generate`

### Error: Database tidak ditemukan
Pastikan file `database/database.sqlite` sudah dibuat atau konfigurasi database di `.env` sudah benar.
