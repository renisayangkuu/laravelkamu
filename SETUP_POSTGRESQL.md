# Setup PostgreSQL untuk Aplikasi Inventaris Rumah

## Konfigurasi Database

Database sudah dikonfigurasi untuk menggunakan PostgreSQL dengan setting berikut:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=inventaris_rumah
DB_USERNAME=postgres
DB_PASSWORD=
```

## Langkah-langkah Setup

### 1. Install PostgreSQL
Jika belum terinstall, download dan install PostgreSQL dari:
https://www.postgresql.org/download/windows/

### 2. Buat Database Baru

Buka pgAdmin atau psql command line, lalu jalankan:

```sql
CREATE DATABASE inventaris_rumah;
```

Atau via command line:
```bash
psql -U postgres
CREATE DATABASE inventaris_rumah;
\q
```

### 3. Update Password di .env

Edit file `.env` dan isi password PostgreSQL Anda:
```
DB_PASSWORD=password_anda
```

### 4. Jalankan Migrasi

```bash
php artisan migrate:fresh
```

### 5. Restart Server

```bash
php artisan serve
```

## Troubleshooting

### Error: could not find driver
Install PHP PostgreSQL extension:
- Buka `php.ini`
- Uncomment baris: `;extension=pdo_pgsql` dan `;extension=pgsql`
- Restart server

### Error: Connection refused
- Pastikan PostgreSQL service sudah running
- Cek port 5432 tidak digunakan aplikasi lain
- Verifikasi host dan port di `.env`

### Error: FATAL: password authentication failed
- Pastikan username dan password di `.env` benar
- Cek `pg_hba.conf` untuk authentication method

## Alternatif: Tetap Gunakan SQLite

Jika ingin kembali ke SQLite, edit `.env`:
```
DB_CONNECTION=sqlite
```

Dan hapus baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
