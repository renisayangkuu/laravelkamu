# Panduan Deploy ke Railway

## Persiapan

### 1. Install Railway CLI (Opsional)
```bash
npm install -g @railway/cli
```

Atau gunakan Railway Dashboard di https://railway.app

### 2. Buat Akun Railway
- Kunjungi https://railway.app
- Sign up dengan GitHub account

## Cara Deploy

### Metode 1: Deploy via GitHub (Recommended)

#### A. Push ke GitHub

1. Initialize Git repository:
```bash
git init
git add .
git commit -m "Initial commit - Aplikasi Inventaris Rumah"
```

2. Buat repository baru di GitHub

3. Push ke GitHub:
```bash
git remote add origin https://github.com/username/inventaris-rumah.git
git branch -M main
git push -u origin main
```

#### B. Deploy di Railway

1. Login ke https://railway.app
2. Klik "New Project"
3. Pilih "Deploy from GitHub repo"
4. Pilih repository Anda
5. Railway akan otomatis detect Laravel dan mulai deploy

#### C. Setup Database PostgreSQL

1. Di Railway dashboard, klik "New" → "Database" → "Add PostgreSQL"
2. PostgreSQL akan otomatis dibuat dan connected
3. Railway akan otomatis set environment variables:
   - `DATABASE_URL`
   - `PGHOST`
   - `PGPORT`
   - `PGDATABASE`
   - `PGUSER`
   - `PGPASSWORD`

#### D. Set Environment Variables

Di Railway dashboard, buka tab "Variables" dan tambahkan:

```
APP_NAME=Inventaris Rumah
APP_ENV=production
APP_KEY=base64:GENERATE_THIS
APP_DEBUG=false
APP_URL=https://your-app.railway.app

DB_CONNECTION=pgsql
DB_HOST=${{PGHOST}}
DB_PORT=${{PGPORT}}
DB_DATABASE=${{PGDATABASE}}
DB_USERNAME=${{PGUSER}}
DB_PASSWORD=${{PGPASSWORD}}

SESSION_DRIVER=file
CACHE_DRIVER=file
```

#### E. Generate APP_KEY

Setelah deploy pertama kali, jalankan di Railway CLI atau tambahkan manual:
```bash
railway run php artisan key:generate --show
```

Copy hasilnya dan paste ke environment variable `APP_KEY`

### Metode 2: Deploy via Railway CLI

```bash
# Login
railway login

# Initialize project
railway init

# Link to project
railway link

# Add PostgreSQL
railway add

# Deploy
railway up

# Set environment variables
railway variables set APP_ENV=production
railway variables set APP_DEBUG=false

# Generate key
railway run php artisan key:generate

# Run migrations
railway run php artisan migrate --force
```

## Setelah Deploy

### 1. Cek Domain
Railway akan memberikan domain otomatis seperti:
`https://inventaris-rumah-production.up.railway.app`

### 2. Update APP_URL
Update environment variable `APP_URL` dengan domain Railway Anda

### 3. Custom Domain (Opsional)
Di Railway dashboard → Settings → Domains → Add Custom Domain

## Troubleshooting

### Error: No application encryption key
```bash
railway run php artisan key:generate
```

### Error: Database connection failed
- Pastikan PostgreSQL service sudah running
- Cek environment variables database sudah benar
- Pastikan menggunakan `${{PGHOST}}` format untuk reference variables

### Error: 500 Internal Server Error
- Set `APP_DEBUG=true` sementara untuk lihat error
- Cek logs: `railway logs`
- Pastikan `APP_KEY` sudah di-set

### Clear Cache
```bash
railway run php artisan config:clear
railway run php artisan cache:clear
railway run php artisan view:clear
```

## Update Aplikasi

Setiap kali push ke GitHub, Railway akan otomatis deploy ulang:
```bash
git add .
git commit -m "Update aplikasi"
git push
```

## Monitoring

- Logs: `railway logs` atau di dashboard
- Metrics: Railway dashboard → Metrics tab
- Database: Railway dashboard → PostgreSQL service

## Biaya

Railway menyediakan:
- $5 credit gratis per bulan
- Pay as you go setelah credit habis
- Estimasi: ~$5-10/bulan untuk aplikasi kecil

## File Penting untuk Railway

✅ `railway.json` - Konfigurasi Railway
✅ `nixpacks.toml` - Build configuration
✅ `Procfile` - Start command
✅ `.env.example` - Template environment variables
✅ `.gitignore` - Exclude files dari Git

## Tips

1. Gunakan Railway PostgreSQL (gratis dalam limit)
2. Set `APP_DEBUG=false` di production
3. Gunakan `SESSION_DRIVER=database` untuk multiple instances
4. Enable HTTPS (otomatis di Railway)
5. Backup database secara berkala

## Support

- Railway Docs: https://docs.railway.app
- Railway Discord: https://discord.gg/railway
- Laravel Docs: https://laravel.com/docs
