# 🚀 Quick Start - Deploy ke Railway

## Langkah Cepat (5 Menit)

### 1️⃣ Push ke GitHub

```bash
# Buat repository baru di GitHub, lalu:
git remote add origin https://github.com/USERNAME/inventaris-rumah.git
git branch -M main
git push -u origin main
```

### 2️⃣ Deploy di Railway

1. Buka https://railway.app
2. Login dengan GitHub
3. Klik **"New Project"**
4. Pilih **"Deploy from GitHub repo"**
5. Pilih repository **inventaris-rumah**
6. Railway akan otomatis mulai deploy ✨

### 3️⃣ Tambah PostgreSQL Database

1. Di Railway project, klik **"New"** → **"Database"** → **"Add PostgreSQL"**
2. Database akan otomatis terkoneksi
3. Environment variables otomatis ter-set

### 4️⃣ Set Environment Variables

Di tab **"Variables"**, tambahkan:

```
APP_NAME=Inventaris Rumah
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app.railway.app

DB_CONNECTION=pgsql
DB_HOST=${{PGHOST}}
DB_PORT=${{PGPORT}}
DB_DATABASE=${{PGDATABASE}}
DB_USERNAME=${{PGUSER}}
DB_PASSWORD=${{PGPASSWORD}}
```

### 5️⃣ Generate APP_KEY

Setelah deploy selesai:

**Opsi A - Via Railway Dashboard:**
1. Buka tab "Deployments"
2. Klik deployment terbaru
3. Buka "View Logs"
4. Cari APP_KEY yang di-generate otomatis

**Opsi B - Via Railway CLI:**
```bash
npm install -g @railway/cli
railway login
railway link
railway run php artisan key:generate --show
```

Copy hasilnya (format: `base64:...`) dan paste ke variable `APP_KEY`

### 6️⃣ Selesai! 🎉

Aplikasi Anda sudah live di:
`https://inventaris-rumah-production.up.railway.app`

## Troubleshooting Cepat

### ❌ Error 500
```bash
# Set APP_DEBUG=true sementara untuk lihat error
railway variables set APP_DEBUG=true

# Cek logs
railway logs
```

### ❌ Database Connection Error
Pastikan format variable benar:
```
DB_HOST=${{PGHOST}}  # Bukan DB_HOST=PGHOST
```

### ❌ No APP_KEY
```bash
railway run php artisan key:generate
```

## Update Aplikasi

Setiap push ke GitHub = auto deploy:
```bash
git add .
git commit -m "Update fitur"
git push
```

## Monitoring

- **Logs**: `railway logs` atau Railway Dashboard
- **Metrics**: Tab "Metrics" di dashboard
- **Database**: Tab PostgreSQL service

## Biaya

- ✅ $5 credit gratis/bulan
- ✅ Cukup untuk aplikasi kecil-menengah
- ✅ Pay as you go setelah credit habis

## Butuh Bantuan?

- 📖 [DEPLOY_RAILWAY.md](DEPLOY_RAILWAY.md) - Panduan lengkap
- 🌐 https://docs.railway.app
- 💬 https://discord.gg/railway

---

**Pro Tips:**
- Gunakan custom domain (gratis)
- Enable auto-deploy dari GitHub
- Set up health checks
- Backup database berkala
