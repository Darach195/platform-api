# Platform Deployment Guide

## Backend (Laravel API)

### Environment Setup (.env)
```env
APP_NAME=Platform
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-mysql-host
DB_PORT=3306
DB_DATABASE=platform_db
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

BROADCAST_DRIVER=reverb
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=your-redis-host
REDIS_PASSWORD=null
REDIS_PORT=6379

AWS_ACCESS_KEY_ID=your-aws-key
AWS_SECRET_ACCESS_KEY=your-aws-secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket

STRIPE_KEY=pk_live_xxx
STRIPE_SECRET=sk_live_xxx
STRIPE_WEBHOOK_SECRET=whsec_xxx

MUX_API_KEY=your-mux-key
MUX_API_SECRET=your-mux-secret
```

### Deploy Commands
```bash
# SSH into server
ssh your-server

# Clone/updates
cd /var/www/platform-api
git pull origin main

# Install dependencies
composer install --optimize-autoloader

# Run migrations
php artisan migrate --force

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart queue workers
php artisan queue:restart

# Start Reverb (WebSocket)
php artisan reverb:start &
```

### Nginx Config
```nginx
server {
    listen 80;
    server_name api.yourdomain.com;
    root /var/www/platform-api/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    location / {
        try_files /index.php =404;
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        include fastcgi_params;
    }
    
    location /ws {
        proxy_pass http://127.0.0.1:8080;
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection "upgrade";
        proxy_set_header Host $host;
    }
}
```

---

## Mobile App (React Native)

### Update API URL
Edit `src/api/index.ts`:
```typescript
const BASE_URL = 'https://api.yourdomain.com/api';
```

### Build iOS (App Store)
```bash
cd PlatformApp

# Update version in app.json
# Build for simulator
npx react-native build-ios --simulator

# Or release to App Store
npx react-native build-ios --distribution
```

### Build Android (Play Store)
```bash
cd PlatformApp/android

# Release APK (unsigned for testing)
./gradlew assembleRelease

# For Play Store, sign with your keystore
keytool -genkeypair -v keystore my-release-key.keystore -alias my-key-alias -keyalg RSA -keysize 2048 -validity 10000
```

---

## Required Services

| Service | Purpose | Cost |
|---------|---------|------|
| MySQL DB | Database | ~$15/mo |
| Redis | Cache/Queue | ~$10/mo |
| AWS S3 | Media storage | ~$5/mo |
| Mux | Video encoding | ~$0.04/min |
| Stripe | Payments | 2.9% + 30¢ |
| Cloudflare | CDN/DNS | Free |

---

## Quick Deploy (VPS)

```bash
# Install on Ubuntu 22.04
sudo apt update && sudo apt upgrade -y

# Install PHP 8.3
sudo add-apt-repository ppa:ondrej/php
sudo apt install php8.3-fpm php8.3-mysql php8.3-curl php8.3-gd php8.3-redis php8.3-xml php8.3-mbstring php8.3-bcmath -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs

# Install MySQL
sudo apt install mysql-server
sudo mysql_secure_installation

# Clone project
cd /var/www
git clone your-repo.git platform-api

# Setup
cd platform-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan config:cache
```

---

## Domain Setup

```
A-record: api.yourdomain.com -> SERVER_IP
CNAME: www.yourdomain.com -> yourdomain.com
```