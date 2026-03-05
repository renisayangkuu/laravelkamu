# Script PowerShell untuk deploy ke Railway
# Pastikan Railway CLI sudah terinstall: npm install -g @railway/cli

Write-Host "🚀 Memulai deployment ke Railway..." -ForegroundColor Green

# Login ke Railway (jika belum)
Write-Host "📝 Login ke Railway..." -ForegroundColor Yellow
railway login

# Initialize project (jika belum)
Write-Host "🔧 Initialize Railway project..." -ForegroundColor Yellow
railway init

# Deploy
Write-Host "📦 Deploying aplikasi..." -ForegroundColor Yellow
railway up

# Set environment variables
Write-Host "⚙️  Setting environment variables..." -ForegroundColor Yellow
railway variables set APP_ENV=production
railway variables set APP_DEBUG=false
railway variables set SESSION_DRIVER=file
railway variables set CACHE_DRIVER=file

# Generate APP_KEY
Write-Host "🔑 Generating application key..." -ForegroundColor Yellow
railway run php artisan key:generate

# Run migrations
Write-Host "🗄️  Running database migrations..." -ForegroundColor Yellow
railway run php artisan migrate --force

Write-Host "✅ Deployment selesai!" -ForegroundColor Green
Write-Host "🌐 Cek aplikasi Anda di Railway dashboard" -ForegroundColor Cyan
