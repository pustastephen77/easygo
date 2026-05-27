# EasyGo Mobile App - React Native + Expo

A complete cross-platform mobile application for the EasyGo travel booking service, built with React Native and Expo.

## Features

- 🌍 Browse flights and hotels
- 🛒 Shopping cart with persistent storage
- 💳 Stripe and PayPal payment integration
- 👤 User authentication and account management
- 📋 Booking history and management
- 🔄 Cross-platform (iOS & Android)
- 📱 Responsive mobile UI
- 🔐 Secure token-based authentication
- 🚀 Expo for easy development and deployment

## Project Structure

```
mobile/
├── app/                          # Expo Router app structure
│   ├── (auth)/                   # Authentication screens
│   │   ├── login.tsx
│   │   ├── signup.tsx
│   │   └── _layout.tsx
│   ├── (tabs)/                   # Main app tabs
│   │   ├── index.tsx            # Home screen
│   │   ├── flights.tsx          # Flights listing
│   │   ├── hotels.tsx           # Hotels listing
│   │   ├── cart.tsx             # Shopping cart
│   │   ├── account.tsx          # User account
│   │   └── _layout.tsx
│   ├── flight-detail.tsx        # Flight details
│   ├── hotel-detail.tsx         # Hotel details
│   ├── checkout.tsx             # Checkout/Payment
│   ├── booking-detail.tsx       # Booking details
│   ├── payment-success.tsx      # Payment confirmation
│   └── _layout.tsx              # Root layout
├── src/
│   ├── components/
│   │   └── UI.tsx              # Reusable UI components
│   ├── hooks/
│   │   └── useData.ts          # Custom data fetching hooks
│   ├── services/
│   │   └── api.ts              # API service layer
│   ├── stores/
│   │   └── index.ts            # Zustand state management
│   ├── types/
│   │   └── index.ts            # TypeScript type definitions
│   └── utils/
├── assets/                      # App icons, splash screens
├── app.json                     # Expo configuration
├── package.json                 # Dependencies
├── tsconfig.json               # TypeScript configuration
└── .env.example                # Environment variables template
```

## Prerequisites

- Node.js 18+ installed
- npm or yarn package manager
- Expo CLI: `npm install -g expo-cli`
- iOS or Android simulator, or physical device

## Installation

### 1. Navigate to mobile directory

```bash
cd mobile
```

### 2. Install dependencies

```bash
npm install
# or
yarn install
```

### 3. Configure environment variables

```bash
# Copy example env file
cp .env.example .env.local

# Edit .env.local and add your configuration
EXPO_PUBLIC_API_URL=http://your-backend-url
EXPO_PUBLIC_STRIPE_PUBLISHABLE_KEY=pk_test_your_key
EXPO_PUBLIC_PAYPAL_CLIENT_ID=your_paypal_client_id
```

### 4. Configure backend API URL

Update the `EXPO_PUBLIC_API_URL` in `.env.local` to point to your PHP backend:

- **Development**: `http://localhost:8000` (local machine)
- **Local Network**: `http://192.168.x.x:8000` (simulator on actual network)
- **Production**: `https://your-domain.com`

## Running the App

### Start Expo development server

```bash
npm start
```

This will display options for running on:
- iOS Simulator: Press `i`
- Android Emulator: Press `a`
- Web Browser: Press `w`
- Scan QR code with Expo Go app on physical device

### For specific platforms

```bash
# iOS only
npm run ios

# Android only
npm run android

# Web
npm run web
```

## Building for Deployment

### Prerequisites for building

Install EAS CLI:
```bash
npm install -g eas-cli
```

### Build APK (Android)

```bash
npm run build-android
```

### Build IPA (iOS)

```bash
npm run build-ios
```

## Backend API Integration

The mobile app connects to the PHP backend via REST API endpoints. Ensure your backend exposes these endpoints:

### Authentication Endpoints
- `POST /api/auth/login` - User login
- `POST /api/auth/signup` - User registration
- `POST /api/auth/logout` - User logout
- `GET /api/auth/me` - Get current user

### Flights Endpoints
- `GET /api/flights` - List all flights
- `GET /api/flights/{id}` - Get flight details
- `GET /api/flights/search` - Search flights

### Hotels Endpoints
- `GET /api/hotels` - List all hotels
- `GET /api/hotels/{id}` - Get hotel details
- `GET /api/hotels/search` - Search hotels

### Destinations Endpoints
- `GET /api/destinations` - List all destinations
- `GET /api/destinations/{id}` - Get destination details

### Bookings Endpoints
- `GET /api/bookings` - List user bookings
- `GET /api/bookings/{id}` - Get booking details
- `POST /api/bookings` - Create new booking

### Payments Endpoints
- `POST /api/payments/create-session` - Create payment session
- `POST /api/payments/confirm` - Confirm payment
- `GET /api/payments/methods` - Get available payment methods

## Backend Setup

See the main [../README.md](../README.md) for PHP backend setup instructions.

### Quick Start Backend

```bash
# From project root
cd .. && php -S localhost:8000

# The API will be available at http://localhost:8000/api
```

## Database Schema

The backend uses SQLite with the following tables:

- `users` - User accounts
- `flights` - Flight listings
- `hotels` - Hotel listings
- `destinations` - Destination listings
- `bookings` - User bookings
- `booking_items` - Items in each booking

See [../database/schema.sql](../database/schema.sql) for full schema.

## State Management

The app uses Zustand for state management:

- **useAuthStore** - Authentication and user session
- **useCartStore** - Shopping cart with local persistence
- **useBookingStore** - User bookings

## Local Storage

AsyncStorage is used for persistent storage:

- `authToken` - User authentication token
- `user` - Current user profile
- `cart` - Shopping cart items

## Error Handling

The app includes comprehensive error handling:

- API request interceptors
- Error messages for user feedback
- Automatic retry capabilities
- Offline support with cached data

## Styling

The app uses React Native's built-in styling with:

- Consistent color scheme defined in `src/components/UI.tsx`
- Responsive layouts that work on all screen sizes
- Tab navigation for easy access to main sections

## Payment Integration

### Stripe

1. Get your Stripe publishable key from [Stripe Dashboard](https://dashboard.stripe.com)
2. Add to `.env.local`: `EXPO_PUBLIC_STRIPE_PUBLISHABLE_KEY=pk_test_...`
3. Backend handles Stripe secret key

### PayPal

1. Get your PayPal Client ID
2. Add to `.env.local`: `EXPO_PUBLIC_PAYPAL_CLIENT_ID=...`

## Authentication Flow

1. User signs up with email and password
2. Backend returns authentication token
3. Token stored securely in device storage
4. Token automatically included in API requests
5. Session persists across app restarts
6. Invalid tokens trigger logout

## Testing

### Test Credentials (after seeding database)

```
Email: test@example.com
Password: password123
```

### Test Data

The database includes sample flights, hotels, and destinations for testing.

## Troubleshooting

### API Connection Issues

If the app can't connect to the backend:

1. Verify backend is running: `php -S localhost:8000`
2. Check `EXPO_PUBLIC_API_URL` in `.env.local`
3. For simulator, use machine IP instead of localhost
4. Check firewall/network settings

### Build Issues

```bash
# Clear cache and rebuild
npm run prebuild

# Or clear node_modules and reinstall
rm -rf node_modules && npm install
```

### Database Issues

```bash
# Reset database
cd ..
php database/create_db.php
php database/seed.sql
```

## Development Tips

1. **Hot Reload**: Changes are automatically reflected during development
2. **Debug**: Use React DevTools: `npm run web` then open DevTools
3. **Network**: Use Android Studio/Xcode network inspector
4. **Logging**: Check Expo console for app logs

## Performance Optimization

- Images are cached automatically
- Cart persists to local storage for instant access
- Lazy loading of flight/hotel lists
- Optimized bundle size with tree-shaking

## Security Best Practices

- Never commit `.env.local` with real keys
- Always use HTTPS in production
- Validate input on both client and backend
- Store sensitive data securely using `expo-secure-store`
- Implement proper CORS on backend

## Additional Resources

- [Expo Documentation](https://docs.expo.dev)
- [React Native Docs](https://reactnative.dev)
- [Expo Router Docs](https://expo.github.io/router)
- [Zustand Documentation](https://github.com/pmndrs/zustand)
- [Stripe Documentation](https://stripe.com/docs)
- [PayPal Developer](https://developer.paypal.com)

## License

This project is part of EasyGo travel booking system.

## Support

For issues or questions, please refer to the main project documentation or create an issue in the repository.
