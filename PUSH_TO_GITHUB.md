# Cara Push ke GitHub

## Langkah 1: Buat Repository di GitHub

1. Buka browser dan login ke GitHub
2. Kunjungi: https://github.com/new
3. Isi form:
   - **Repository name**: `laravelkamu`
   - **Description**: "Aplikasi Inventaris Rumah dengan Laravel dan PostgreSQL"
   - **Visibility**: Public (untuk deploy gratis di Railway)
   - **JANGAN centang**: "Add a README file"
   - **JANGAN centang**: "Add .gitignore"
   - **JANGAN centang**: "Choose a license"
4. Klik **"Create repository"**

## Langkah 2: Push Code

Setelah repository dibuat, jalankan command berikut di terminal:

```bash
git push -u origin main
```

Jika diminta username dan password:
- **Username**: renisayangkuu
- **Password**: Gunakan Personal Access Token (bukan password GitHub)

### Cara Membuat Personal Access Token:

1. Buka: https://github.com/settings/tokens
2. Klik "Generate new token" → "Generate new token (classic)"
3. Beri nama: "Laravel Deploy"
4. Pilih scope: **repo** (centang semua)
5. Klik "Generate token"
6. **COPY token** (hanya muncul sekali!)
7. Gunakan token ini sebagai password saat push

## Langkah 3: Verifikasi

Setelah push berhasil, buka:
https://github.com/renisayangkuu/laravelkamu

Anda akan melihat semua file sudah ter-upload!

## Troubleshooting

### Error: Authentication failed
Gunakan Personal Access Token, bukan password GitHub.

### Error: Repository not found
Pastikan repository sudah dibuat di GitHub terlebih dahulu.

### Error: Permission denied
Pastikan Anda login dengan akun yang benar (renisayangkuu).

## Setelah Push Berhasil

Lanjut ke deployment Railway:
1. Buka file: QUICK_START_RAILWAY.md
2. Ikuti langkah 2-6 untuk deploy ke Railway
