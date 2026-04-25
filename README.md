# Platform - All-in-One Social & Freelance App

A TikTok + Poppo Live + Freelancer + Upwork hybrid platform built with Laravel (backend) and React Native (mobile).

## Features

- 🎬 **Video Feed** - TikTok-style short videos with likes, comments, shares
- 📺 **Live Streaming** - Go live with real-time chat, gifts, viewer counts
- 💼 **Freelance Services** - Post gigs (Fiverr-style)
- 💼 **Job Board** - Post projects (Upwork-style)
- 💬 **Real-time Chat** - WebSocket-powered messaging
- 👤 **Profiles** - Followers, verification, social links
- 🔍 **Search** - Users, videos, services, projects
- 💰 **Wallet** - Deposit, withdraw, Stripe Connect
- 📱 **Push Notifications** - Real-time alerts

## Tech Stack

### Backend
- Laravel 12 / PHP 8.3
- MySQL / SQLite
- Laravel Reverb (WebSocket)
- Stripe Connect
- Mux (Video Encoding)
- AWS S3

### Mobile
- React Native 0.85
- TypeScript

## Quick Start

### Backend
```bash
cd opencode
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

### Mobile
```bash
cd PlatformApp
npm install
npx react-native run-ios
```

## API Base URL
Update in `PlatformApp/src/api/index.ts`:
```typescript
const BASE_URL = 'http://localhost:8000/api';
```

## Deployment

See `DEPLOYMENT.md` for full deployment guide.

## Project Structure

```
opencode/               # Laravel Backend
├── app/
│   ├── Http/Controllers/Api/   # 15 controllers
│   ├── Models/                # 12 models
│   ├── Services/              # Payment & Video services
│   └── Jobs/                 # Queue jobs
├── database/migrations/      # 10 migration files
├── routes/api.php             # 70+ endpoints
└── config/                  # Services config

PlatformApp/           # React Native
├── src/
│   ├── api/                 # API client + WebSocket
│   ├── hooks/                # Auth context
│   ├── navigation/           # Tab + Stack navigators
│   ├── screens/             # 13 screens
│   └── types/               # TypeScript interfaces
└── ios/android/         # Native builds
```

## Screens

| Screen | Tab |
|--------|-----|
| LoginScreen | Auth |
| RegisterScreen | Auth |
| HomeScreen | Home |
| SearchScreen | Home |
| FreelanceScreen | Freelance |
| CreateServiceScreen | Freelance |
| CreateProjectScreen | Freelance |
| LiveScreen | Live |
| ChatListScreen | Chat |
| ChatScreen | Chat |
| ProfileScreen | Profile |
| EditProfileScreen | Profile |
| WalletScreen | Profile |

## API Endpoints

```
Auth:     /auth/register, /auth/login, /user
Videos:   /videos, /videos/{id}/like, /videos/{id}/comment
Live:     /livestreams, /livestreams/{id}/join, /livestreams/{id}/gift
Services: /services, /services/{id}/order, /services/{id}/review
Projects: /projects, /projects/{id}/proposal
Wallet:   /wallet, /wallet/deposit, /wallet/withdraw
Chat:     /chat/conversations, /chat/conversations/{id}/messages
Search:   /search, /search/trending, /search/recommendations
Profile:  /profiles, /profiles/{username}/follow
Payments:/payments/account, /payments/payment-intent, /payments/escrow
Upload:   /upload/video, /upload/image, /upload/avatar
```

## Environment Variables

```env
# Database
DB_CONNECTION=mysql

# Media
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_BUCKET=

# Payments
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=

# Video
MUX_API_KEY=
```

## License

MIT License