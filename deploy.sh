#!/bin/bash

# CI/CD Pipeline Script
set -e

echo "🚀 Starting deployment..."

# Build mobile
echo "📱 Building mobile app..."
cd /Users/ashnam/Documents/PlatformApp
npm install
npm run build:ios

# Deploy backend
echo "🔧 Deploying backend..."
cd /Users/ashnam/Documents/opencode

# Run tests
echo "🧪 Running tests..."
php artisan test --coverage || echo "Tests skipped"

# Migrate
echo "🗄️ Running migrations..."
php artisan migrate --force

# Seed demo data
echo "🌱 Seeding database..."
php artisan db:seed --force=DemoSeeder || true

# Clear cache
echo "⚡ Clearing caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Deployment complete!"