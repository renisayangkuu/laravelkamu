#!/bin/bash

# Script untuk deploy ke Railway
# Pastikan Railway CLI sudah terinstall: npm install -g @railway/cli

echo "🚀 Memulai deployment ke Railway..."

# Login ke Railway (jika belum)
echo "📝 Login ke Railway..."
railway login

# Initialize project (jika belum)
echo "🔧 Initialize Railway project..."
railway init

# Deploy
echo "📦 Deploying aplikasi..."
railway up

# Set environment variables
echo "⚙️  Setting environment variables..."
railway variables set APP_ENV=production
railway variables set APP_DEBUG=false
railway variables set SESSION_DRIVER=file
railway variables set CACHE_DRIVER=file

# Generate APP_KEY
echo "🔑 Generating application key..."
railway run php artisan key:generate

# Run migrations
echo "🗄️  Running database migrations..."
railway run php artisan migrate --force

echo "✅ Deployment selesai!"
echo "🌐 Cek aplikasi Anda di Railway dashboard"
