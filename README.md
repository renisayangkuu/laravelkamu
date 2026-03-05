# Aplikasi Inventaris Rumah

Aplikasi web sederhana untuk mengelola inventaris barang-barang di rumah menggunakan Laravel.

## Fitur
- Tambah, edit, dan hapus item inventaris
- Menyimpan informasi: nama, kategori, jumlah, lokasi, tanggal pembelian, harga, dan catatan
- Tampilan responsif dengan Tailwind CSS
- Pagination untuk daftar inventaris

## Instalasi

1. Clone atau copy file-file ini ke folder proyek Laravel Anda

2. Jalankan migrasi database:
```bash
php artisan migrate
```

3. Jalankan server development:
```bash
php artisan serve
```

4. Buka browser dan akses: http://localhost:8000

## Catatan
- Pastikan Anda sudah menginstall Laravel dan mengkonfigurasi database di file `.env`
- File-file ini adalah komponen tambahan untuk proyek Laravel yang sudah ada
- Jika memulai dari awal, install Laravel terlebih dahulu dengan: `composer create-project laravel/laravel inventaris-rumah`
