# EasyGo — Demo Travel Booking

📱 Mobile App (React Native + Expo)

Full Stack Features:
✅ Authentication - Login/signup with secure session management
✅ Browse Products - Flights, hotels, destinations with detailed views
✅ Shopping Cart - Add/remove items, persistent local storage
✅ Checkout Process - Travel date selection, order summary
✅ Payment Integration - Stripe and PayPal ready (demo-configured)
✅ Booking Management - View booking history and details
✅ User Account - Profile management and settings
✅ Tab Navigation - Easy access to all features
✅ Responsive Design - Works on iOS & Android

Tech Stack:
Framework: React Native + Expo
Routing: Expo Router (native-like navigation)
State: Zustand (lightweight state management)
HTTP: Axios (auto-auth interceptors)
Storage: AsyncStorage (persistent data)
Language: TypeScript

REST API Endpoints
Complete API for mobile app:

POST /api/auth/login - User authentication
POST /api/auth/signup - Registration
GET /api/flights - Browse flights
GET /api/hotels - Browse hotels
POST /api/bookings - Create booking
POST /api/payments/create-session - Payment processing
Plus 10+ more endpoints


 Project Structure

 d:\easygo\
├── mobile/                 # React Native + Expo app
│   ├── app/               # Screens & routing
│   ├── src/               # Components, services, state
│   └── package.json       # Dependencies
├── api/                   # REST API endpoints
│   ├── router.php         # Main router
│   └── helpers.php        # Helper functions
├── QUICKSTART.md          # 10-minute setup guide
├── INTEGRATION_GUIDE.md   # Full architecture
└── PROJECT_SUMMARY.md     # Complete overview

Quick Start

Backend (5 minutes): 
# Start server
php -S localhost:8000

# Initialize database
php database/create_db.php

Mobile App (5 minutes):
cd mobile
npm install
cp .env.example .env.local
npm start

Documentation
I've created comprehensive guides:

QUICKSTART.md - Get running in 10 min
mobile/README.md - Mobile app docs
api/README.md - API reference
INTEGRATION_GUIDE.md - Full architecture
PROJECT_SUMMARY.md - Complete overview
🎯 Key Features
Full Authentication Flow - Secure login/signup with token management
Persistent Cart - Items saved locally between sessions
Payment Ready - Stripe & PayPal integration points
Database Sync - User bookings linked to database
Error Handling - Comprehensive error messages and retry logic
Offline Support - AsyncStorage for offline capability
TypeScript - Full type safety throughout

✨ What's Included
✅ 5 main screens (Home, Flights, Hotels, Cart, Account)
✅ 5 detail/transaction screens
✅ Complete API service layer
✅ State management system
✅ Reusable UI components
✅ TypeScript type definitions
✅ 12+ API endpoints
✅ Database schema with users table
✅ URL routing (.htaccess)
✅ Full documentation
