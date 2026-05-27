# EasyGo Full Stack Integration Guide

This document provides a complete overview of integrating the React Native + Expo mobile app with the PHP backend for the EasyGo travel booking system.

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                   Mobile App (React Native + Expo)          │
│                                                               │
│  ┌─────────────────────────────────────────────────────┐   │
│  │ Screens (Flights, Hotels, Cart, Checkout, Account) │   │
│  └──────────────────┬──────────────────────────────────┘   │
│                     │                                         │
│  ┌──────────────────▼──────────────────────────────────┐   │
│  │ Components (UI, Cards, Forms, Navigation)           │   │
│  └──────────────────┬──────────────────────────────────┘   │
│                     │                                         │
│  ┌──────────────────▼──────────────────────────────────┐   │
│  │ State Management (Zustand Stores)                   │   │
│  │ ├── AuthStore (User, Session)                       │   │
│  │ ├── CartStore (Items, Total)                        │   │
│  │ └── BookingStore (User Bookings)                    │   │
│  └──────────────────┬──────────────────────────────────┘   │
│                     │                                         │
│  ┌──────────────────▼──────────────────────────────────┐   │
│  │ API Service Layer (Axios HTTP Client)              │   │
│  │ ├── Interceptors (Auth, Error Handling)            │   │
│  │ └── Endpoints (Auth, Flights, Hotels, etc.)        │   │
│  └──────────────────┬──────────────────────────────────┘   │
│                     │                                         │
│  ┌──────────────────▼──────────────────────────────────┐   │
│  │ Local Storage (AsyncStorage)                        │   │
│  │ ├── Auth Token                                      │   │
│  │ ├── User Profile                                    │   │
│  │ └── Shopping Cart                                   │   │
│  └──────────────────┬──────────────────────────────────┘   │
└─────────────────────┼──────────────────────────────────────┘
                      │
                      │ HTTP/REST API
                      │ (JSON over HTTPS)
                      │
┌─────────────────────▼──────────────────────────────────────┐
│                    PHP Backend                             │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐ │
│  │ API Router (api/router.php)                         │ │
│  │ ├── URL Rewriting (.htaccess)                       │ │
│  │ └── Request Dispatching                             │ │
│  └──────────────┬──────────────────────────────────────┘ │
│                 │                                          │
│  ┌──────────────▼──────────────────────────────────────┐ │
│  │ API Handlers                                         │ │
│  │ ├── Authentication (Login, Signup, Logout)         │ │
│  │ ├── Flights (List, Details, Search)                │ │
│  │ ├── Hotels (List, Details, Search)                 │ │
│  │ ├── Bookings (Create, List, Details)               │ │
│  │ ├── Payments (Sessions, Confirmations)             │ │
│  │ └── Cart (Items, Count)                             │ │
│  └──────────────┬──────────────────────────────────────┘ │
│                 │                                          │
│  ┌──────────────▼──────────────────────────────────────┐ │
│  │ Database (SQLite)                                   │ │
│  │ ├── users                                            │ │
│  │ ├── flights                                          │ │
│  │ ├── hotels                                           │ │
│  │ ├── destinations                                     │ │
│  │ ├── bookings                                         │ │
│  │ └── booking_items                                    │ │
│  └─────────────────────────────────────────────────────┘ │
└──────────────────────────────────────────────────────────┘
```

## Technology Stack

### Mobile (Frontend)
- **Framework**: React Native
- **Build Tool**: Expo (EAS)
- **Routing**: Expo Router
- **State Management**: Zustand
- **HTTP Client**: Axios
- **Local Storage**: AsyncStorage
- **Language**: TypeScript
- **UI Components**: React Native built-in
- **Payments**: Stripe React Native, PayPal SDK

### Backend (API Server)
- **Language**: PHP 7.4+
- **Database**: SQLite
- **Web Framework**: Native PHP (no framework)
- **Authentication**: Session-based (PHP Sessions)
- **API Format**: REST with JSON

## Data Flow

### Authentication Flow

```
1. User enters credentials on signup/login screen
   ↓
2. React Native app sends POST request to /api/auth/login or /api/auth/signup
   ↓
3. PHP validates credentials and checks database
   ↓
4. On success: Creates session and returns user data + token
   ↓
5. React Native stores token in AsyncStorage and updates AuthStore
   ↓
6. Token is automatically attached to all subsequent API requests
   ↓
7. On logout: Token is cleared from storage and session is destroyed
```

### Shopping Flow

```
1. User browses flights/hotels from /api/flights or /api/hotels
   ↓
2. User adds items to cart (stored in CartStore + AsyncStorage)
   ↓
3. User proceeds to checkout
   ↓
4. App sends POST request to /api/bookings with cart items
   ↓
5. PHP creates booking in database and returns booking ID
   ↓
6. App switches to payment screen
   ↓
7. User selects payment method (Stripe/PayPal)
   ↓
8. App sends POST request to /api/payments/create-session
   ↓
9. PHP generates payment session and returns session ID
   ↓
10. User completes payment
    ↓
11. App sends POST request to /api/payments/confirm
    ↓
12. PHP confirms payment and updates booking status
    ↓
13. App shows success message
```

## Setup Checklist

### Prerequisites
- [ ] Node.js 18+ installed
- [ ] PHP 7.4+ installed
- [ ] Expo CLI installed (`npm install -g expo-cli`)
- [ ] Git version control (optional)

### Backend Setup
- [ ] Copy project to web root
- [ ] Create SQLite database: `php database/create_db.php`
- [ ] Seed sample data: `php database/seed.sql`
- [ ] Configure .htaccess for API routing
- [ ] Test backend locally: `php -S localhost:8000`

### API Setup
- [ ] Verify API router is accessible at `/api/auth/me`
- [ ] Test authentication endpoints with cURL or Postman
- [ ] Verify database tables include users table
- [ ] Configure CORS headers if using different domain

### Mobile Setup
- [ ] Navigate to `mobile/` directory
- [ ] Install dependencies: `npm install`
- [ ] Create `.env.local` from `.env.example`
- [ ] Configure `EXPO_PUBLIC_API_URL` (e.g., http://192.168.x.x:8000)
- [ ] Configure payment keys (Stripe, PayPal)

### Development
- [ ] Start mobile app: `npm start`
- [ ] Start backend: `php -S localhost:8000`
- [ ] Test authentication flow (signup/login)
- [ ] Test browsing flights and hotels
- [ ] Test adding items to cart
- [ ] Test checkout and payment flow
- [ ] Test account and booking history

## Key Integration Points

### 1. User Authentication

**Mobile App** → **Backend API**

```javascript
// Mobile: Login request
const response = await apiService.login(email, password);

// Backend: Handle login
POST /api/auth/login
{
  "email": "user@example.com",
  "password": "password123"
}

// Backend Response
{
  "success": true,
  "user": { "id": 1, "name": "John", "email": "..." },
  "token": "session_abc123"
}

// Mobile: Store token and user
await AsyncStorage.setItem('authToken', response.token);
authStore.setUser(response.user);
```

### 2. Product Browsing

**Mobile App** → **Backend API** → **Database**

```javascript
// Mobile: Request flights list
const flights = await apiService.getFlights();

// Backend: Query database
SELECT id, name, price, description FROM flights

// Return to mobile
{
  "success": true,
  "data": [
    { "id": 1, "name": "NYC", "price": 299, "description": "..." }
  ]
}
```

### 3. Booking Creation

**Mobile App** → **Backend API** → **Database**

```javascript
// Mobile: Send booking request
const booking = await apiService.createBooking(
  name, email, items, travelDate
);

// Backend: Insert booking and items
INSERT INTO bookings VALUES (...)
INSERT INTO booking_items VALUES (...)

// Return booking ID
{
  "success": true,
  "data": { "id": 123, "total": 599.99, ... }
}

// Mobile: Proceed to payment with booking ID
router.push(`/checkout?bookingId=123&amount=599.99`);
```

### 4. Payment Processing

**Mobile App** → **Payment Gateway** (Stripe/PayPal) → **Backend API**

```javascript
// Mobile: Create payment session
const session = await apiService.createPaymentSession(bookingId, total);

// Backend: Generate Stripe/PayPal session
// Return session ID and client secret

// Mobile: Process payment with gateway

// Mobile: Confirm payment
const confirmation = await apiService.confirmPayment(sessionId, bookingId);

// Backend: Verify payment and update booking status
UPDATE bookings SET status = 'paid' WHERE id = ?

// Mobile: Show success
```

## Environment Configuration

### Mobile `.env.local`

```env
# API Server URL
EXPO_PUBLIC_API_URL=http://192.168.1.100:8000

# Stripe Keys
EXPO_PUBLIC_STRIPE_PUBLISHABLE_KEY=pk_test_xxxxx

# PayPal Keys
EXPO_PUBLIC_PAYPAL_CLIENT_ID=xxxxx
```

### Backend Configuration (if needed)

Create `config/config.php`:

```php
<?php
return [
    'database' => [
        'path' => __DIR__ . '/../database/booking.db',
    ],
    'stripe' => [
        'secret_key' => getenv('STRIPE_SECRET_KEY'),
    ],
    'paypal' => [
        'secret' => getenv('PAYPAL_SECRET'),
    ],
    'cors' => [
        'allowed_origins' => [
            'http://localhost:19000',
            'http://192.168.1.100:19000',
        ],
    ],
];
?>
```

## Testing the Integration

### 1. Test API Endpoints

```bash
# Start backend
php -S localhost:8000

# Test authentication endpoint
curl http://localhost:8000/api/auth/login \
  -X POST \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Should return: 
# {"success":true,"message":"Login successful","user":{...},"token":"..."}
```

### 2. Test Mobile App Connection

```bash
# Start mobile app
cd mobile
npm start

# Press 'i' for iOS or 'a' for Android

# Use app to:
# - Sign up with new account
# - Browse flights
# - Add items to cart
# - Proceed to checkout
# - Complete payment (test mode)
```

### 3. Verify Data in Database

```bash
# Check users table
sqlite3 database/booking.db "SELECT * FROM users;"

# Check bookings
sqlite3 database/booking.db "SELECT * FROM bookings;"

# Check booking items
sqlite3 database/booking.db "SELECT * FROM booking_items;"
```

## Debugging Tips

### Mobile App Issues

**White screen on startup**
- Check console for errors: `npm start` shows logs
- Verify API_URL is reachable
- Check AsyncStorage permissions

**API calls failing**
- Use React DevTools Network tab (web version)
- Check `apiService.ts` interceptors
- Verify backend is running

**Payments not working**
- Verify Stripe/PayPal keys in .env.local
- Check payment error in app UI
- Review backend payment handler

### Backend Issues

**API returning 404**
- Verify .htaccess rewrite rules
- Check API router is at `api/router.php`
- Test with direct file access

**Authentication failing**
- Check session is enabled in php.ini
- Verify users table exists and has data
- Check password hashing in signup handler

**Database errors**
- Verify database file exists: `database/booking.db`
- Check file permissions (should be writable)
- Run `php database/create_db.php` to reinitialize

## Performance Optimization

### Mobile App
- Implement pagination for large lists
- Cache API responses appropriately
- Lazy load images
- Use React.memo for expensive components

### Backend
- Add database indexes on frequently searched columns
- Implement response caching headers
- Optimize queries (use EXPLAIN QUERY PLAN)
- Consider response pagination

## Security Considerations

### Mobile App
- Store sensitive data securely (use expo-secure-store)
- Never hardcode API keys in code
- Use HTTPS in production
- Implement certificate pinning

### Backend API
- Validate all input on server side
- Use prepared statements (already done)
- Implement rate limiting
- Add HTTPS enforcement
- Restrict CORS origins
- Sanitize error messages

## Production Deployment

### Backend Deployment
1. Deploy PHP files to production server
2. Configure .htaccess for production domain
3. Set secure database permissions
4. Enable HTTPS/SSL
5. Configure environment variables

### Mobile App Deployment

**iOS**
```bash
npm run build-ios
# Submit to Apple App Store
```

**Android**
```bash
npm run build-android
# Submit to Google Play Store
```

## Troubleshooting Integration

| Issue | Solution |
|-------|----------|
| App can't connect to API | Check EXPO_PUBLIC_API_URL, use machine IP instead of localhost |
| 404 on API endpoints | Verify .htaccess or nginx routing, check api/router.php exists |
| Login always fails | Check database has users table, verify password hashing |
| Cart not persisting | Check AsyncStorage permissions, verify JSON serialization |
| Payment failures | Verify payment keys are correct, check payment handler logs |

## Next Steps

1. **Customize UI**: Update colors, fonts, and layouts in `src/components/UI.tsx`
2. **Add more features**: Implement filters, sorting, reviews, ratings
3. **Improve payments**: Integrate real Stripe/PayPal accounts
4. **Add notifications**: Implement push notifications with Expo Notifications
5. **Analytics**: Add event tracking and analytics
6. **Internationalization**: Support multiple languages
7. **Offline support**: Implement offline caching and sync

## Resources

- [Expo Documentation](https://docs.expo.dev)
- [React Native API Reference](https://reactnative.dev/docs/getting-started)
- [Axios Documentation](https://axios-http.com/docs/intro)
- [Zustand Store Guide](https://github.com/pmndrs/zustand)
- [PHP REST API Best Practices](https://restfulapi.net/)
- [SQLite Documentation](https://www.sqlite.org/docs.html)

## Support

For issues or questions:
1. Check the relevant README files (mobile/README.md, api/README.md)
2. Review error logs and console output
3. Test individual components in isolation
4. Refer to official documentation for each technology
5. Consult the troubleshooting guides above

---

**Last Updated**: May 2024
**Version**: 1.0.0
