# Aplikasi Inventaris Rumah

Aplikasi web sederhana untuk mengelola inventaris barang-barang di rumah menggunakan Laravel dan PostgreSQL.

[![Deploy on Railway](https://railway.app/button.svg)](https://railway.app/new/template?template=https://github.com/yourusername/inventaris-rumah)

## Fitur
- ✅ Tambah, edit, dan hapus item inventaris
- ✅ Menyimpan informasi: nama, kategori, jumlah, lokasi, tanggal pembelian, harga, dan catatan
- ✅ Tampilan responsif dengan Tailwind CSS
- ✅ Pagination untuk daftar inventaris
- ✅ Database PostgreSQL
- ✅ Ready untuk deploy ke Railway

## Tech Stack
- Laravel 10
- PostgreSQL
- Tailwind CSS
- PHP 8.2

## Instalasi Lokal

1. Clone repository:
```bash
git clone https://github.com/yourusername/inventaris-rumah.git
cd inventaris-rumah
```

2. Install dependencies:
```bash
composer install
```

3. Copy .env.example ke .env:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Setup database PostgreSQL dan update .env:
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inventaris_rumah
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

6. Jalankan migrasi:
```bash
php artisan migrate
```

7. Jalankan server:
```bash
php artisan serve
```

8. Buka browser: http://localhost:8000

## Deploy ke Railway

Lihat panduan lengkap di [DEPLOY_RAILWAY.md](DEPLOY_RAILWAY.md)

### Quick Deploy

1. Push ke GitHub
2. Login ke [Railway](https://railway.app)
3. Klik "New Project" → "Deploy from GitHub repo"
4. Pilih repository ini
5. Tambahkan PostgreSQL database
6. Set environment variables
7. Deploy!

## Screenshot

(Tambahkan screenshot aplikasi Anda di sini)

## Lisensi

MIT License

## Kontribusi

Pull requests are welcome!
