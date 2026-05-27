# EasyGo Mobile + Backend - Quick Start Guide

Get the EasyGo travel booking system running locally in 10 minutes!

## Prerequisites

Make sure you have:
- Node.js 18+ ([download](https://nodejs.org))
- PHP 7.4+ ([download](https://www.php.net/downloads) or use XAMPP)
- Expo CLI: `npm install -g expo-cli`
- Git ([optional](https://git-scm.com))

## Quick Start (Backend)

### Step 1: Start PHP Backend Server

```bash
# From project root directory
php -S localhost:8000

# You should see:
# [Mon May 28 12:00:00 2024] Development Server started at http://localhost:8000
```

### Step 2: Initialize Database

```bash
# From project root, run:
php database/create_db.php

# This creates SQLite database with sample data
```

### Step 3: Test Backend API

Open your browser or use curl:

```bash
# Test flights endpoint
curl http://localhost:8000/api/flights

# Should return JSON with flights data
```

✅ **Backend ready!**

## Quick Start (Mobile App)

### Step 1: Install Dependencies

```bash
cd mobile
npm install

# Wait for installation to complete (~5 minutes)
```

### Step 2: Configure Environment

```bash
# Copy environment template
cp .env.example .env.local

# Open .env.local and update (important for local development):
# Windows/Mac: Use your machine's IP address instead of localhost
# Find your IP: 
#   - Windows: ipconfig (look for IPv4 Address)
#   - Mac/Linux: ifconfig (look for inet)

# Example .env.local:
EXPO_PUBLIC_API_URL=http://192.168.1.100:8000
EXPO_PUBLIC_STRIPE_PUBLISHABLE_KEY=pk_test_xxx
EXPO_PUBLIC_PAYPAL_CLIENT_ID=your_client_id
```

### Step 3: Start Mobile App

```bash
# From mobile directory
npm start

# You'll see options:
# › Press i to open iOS Simulator
# › Press a to open Android Emulator  
# › Press w to open web version
# › Press r to reload
# › Press q to quit

# For first time, press 'w' to test in web browser
```

### Step 4: Test the App

1. **Sign Up**: Create a new account
2. **Browse**: Click "Flights" tab to see available flights
3. **Add to Cart**: Click "Add to Cart" on any flight
4. **Checkout**: Go to cart and click "Proceed to Checkout"
5. **Complete**: Follow payment flow

✅ **Mobile app ready!**

## Troubleshooting

### Backend Issues

**"PHP not found"**
```bash
# Reinstall PHP or add to PATH
# Windows: https://www.php.net/manual/en/install.windows.php
# Mac: brew install php
```

**"Cannot connect to localhost:8000"**
```bash
# Port might be in use. Try:
php -S localhost:8080

# Or find what's using port 8000:
# Windows: netstat -ano | findstr :8000
# Mac/Linux: lsof -i :8000
```

**"Database file not found"**
```bash
# Recreate database:
php database/create_db.php
```

### Mobile App Issues

**"Cannot connect to API"**
1. Check backend is running: `php -S localhost:8000`
2. Verify API URL in .env.local
3. Use your machine's IP instead of localhost
4. For simulator on Android: use 10.0.2.2 instead of localhost

**"Blank screen on startup"**
1. Check console for errors
2. Press 'r' to reload
3. Clear cache: `npm start -- --reset-cache`

**"Dependencies not installing"**
```bash
# Clear npm cache and retry
npm cache clean --force
npm install
```

## API Endpoints

Here are the main endpoints available:

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/api/auth/login` | User login |
| POST | `/api/auth/signup` | User registration |
| GET | `/api/flights` | List all flights |
| GET | `/api/hotels` | List all hotels |
| POST | `/api/bookings` | Create booking |
| GET | `/api/bookings` | Get user bookings |
| POST | `/api/payments/create-session` | Create payment |

## Test Credentials

After setup, you can use these test credentials (if database seeded):

```
Email: test@example.com
Password: password123
```

Or create your own account via Sign Up.

## File Structure Overview

```
easygo/
├── mobile/              ← React Native + Expo app
│   ├── app/            ← App screens and routing
│   ├── src/            ← TypeScript source code
│   └── package.json    ← Dependencies
├── api/                ← REST API endpoints
│   └── router.php      ← Main API router
├── database/           ← SQLite database
│   ├── booking.db      ← Database file
│   └── schema.sql      ← Database schema
├── inc/                ← Shared PHP includes
│   └── db.php          ← Database connection
└── .htaccess           ← URL rewriting rules
```

## Next Steps

1. **Customize**: Edit mobile app UI in `mobile/src/components/UI.tsx`
2. **Add features**: Create new screens in `mobile/app/`
3. **Integrate payments**: Configure Stripe/PayPal keys
4. **Deploy**: See [INTEGRATION_GUIDE.md](./INTEGRATION_GUIDE.md) for deployment

## Full Documentation

For more detailed information:
- **Mobile App**: [mobile/README.md](./mobile/README.md)
- **Backend API**: [api/README.md](./api/README.md)
- **Full Integration**: [INTEGRATION_GUIDE.md](./INTEGRATION_GUIDE.md)

## Development Workflow

### Typical Development Session

```bash
# Terminal 1: Start Backend Server
php -S localhost:8000

# Terminal 2: Start Mobile App
cd mobile
npm start

# Then in browser/emulator:
# Press 'w' for web, 'i' for iOS, 'a' for Android

# To reload after changes:
# Press 'r' in terminal
```

### Making Changes

- **Backend**: Edit PHP files, refresh page/app
- **Mobile**: Edit TypeScript files, auto-reload (or press 'r')
- **Database**: Edit SQL files, run `php database/create_db.php`

## Common Commands

```bash
# Backend
php -S localhost:8000          # Start server
php database/create_db.php     # Initialize database

# Mobile
cd mobile                       # Navigate to mobile app
npm install                    # Install dependencies
npm start                      # Start development server
npm run ios                    # Run on iOS
npm run android               # Run on Android
npm run web                   # Run on web
npm run build-android         # Build APK
npm run build-ios             # Build IPA
```

## Performance Tips

1. **Use machine IP for API URL** instead of localhost when using simulator
2. **Clear app cache** if experiencing issues: `npm start -- --reset-cache`
3. **Keep backend window open** during development
4. **Monitor logs** in both terminal windows for errors

## Security Note

This is a demo/development setup. For production:

1. Enable HTTPS
2. Use strong environment variables
3. Implement rate limiting
4. Add input validation
5. Use secure session storage
6. Configure CORS properly
7. Keep dependencies updated

## Getting Help

1. **Check logs**: Look at terminal output for errors
2. **Read README files**: Each component has detailed docs
3. **Debug**: Use browser DevTools (web version)
4. **Test API**: Use Postman to test endpoints separately
5. **Refer to original docs**: Expo, React Native, PHP documentation

## What's Next?

After everything works:

1. **Add more features**: Wishlist, reviews, ratings
2. **Improve UI**: Custom animations, images
3. **Mobile-specific**: Push notifications, biometric auth
4. **Production**: Deploy backend to server, publish app to stores

## Useful Links

- [Expo Documentation](https://docs.expo.dev)
- [React Native Guide](https://reactnative.dev)
- [PHP Documentation](https://www.php.net/docs.php)
- [Stripe Integration](https://stripe.com/docs)
- [PayPal Developer](https://developer.paypal.com)

---

**Congratulations!** You now have a fully functional travel booking system running locally. 🎉

For issues, refer to the full documentation in INTEGRATION_GUIDE.md or specific README files.
