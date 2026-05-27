# EasyGo API Setup for Mobile Integration

This guide explains how to set up the REST API endpoints for the React Native mobile app.

## API Architecture

The API follows RESTful conventions and is structured as follows:

```
/api/
  ├── auth/
  ├── flights/
  ├── hotels/
  ├── destinations/
  ├── bookings/
  ├── payments/
  └── cart/
```

## File Structure

```
api/
├── router.php          # Main API router (request dispatcher)
├── helpers.php         # Helper functions (responses, auth, etc.)
├── middleware/         # (For future middleware)
├── auth/              # Auth endpoint handlers
├── flights/           # Flight endpoint handlers
├── hotels/            # Hotel endpoint handlers
├── bookings/          # Booking endpoint handlers
└── payments/          # Payment endpoint handlers
```

## Setup Instructions

### 1. Web Server Configuration

For the API router to work, you need to configure URL rewriting. 

#### Apache (.htaccess)

Create or update `.htaccess` in the web root:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    
    # Skip actual files and directories
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    
    # Route all /api/* requests to router.php
    RewriteRule ^api/(.*)$ api/router.php [L,QSA]
</IfModule>
```

#### Nginx Configuration

Add to your nginx server block:

```nginx
location /api/ {
    try_files $uri $uri/ /api/router.php?$query_string;
}
```

#### PHP Built-in Server

For local development with PHP's built-in server:

```bash
php -S localhost:8000 -t . router.php
```

### 2. Enable CORS

The API has CORS headers enabled for cross-origin requests from the mobile app:

```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
```

To restrict CORS to specific origins in production:

```php
$allowedOrigins = ['https://yourdomain.com'];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowedOrigins)) {
    header('Access-Control-Allow-Origin: ' . $origin);
}
```

### 3. Database Updates

Ensure your database includes the users table:

```bash
php database/create_db.php
```

The schema will automatically include:
- `users` table for authentication
- Updated `bookings` table with user_id foreign key

### 4. Session Configuration

The API uses PHP sessions for authentication. Ensure sessions are enabled in `php.ini`:

```ini
session.use_cookies = 1
session.use_only_cookies = 1
session.auto_start = 0
```

## API Endpoints Reference

### Authentication

#### Login
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com"
  },
  "token": "session_token_here"
}
```

#### Signup
```
POST /api/auth/signup
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}

Response: (same as login)
```

#### Get Current User
```
GET /api/auth/me
Authorization: Bearer session_token_here

Response:
{
  "success": true,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com"
  }
}
```

### Flights

#### List Flights
```
GET /api/flights

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "New York",
      "price": 299.99,
      "description": "Flight to New York"
    }
  ]
}
```

#### Get Flight Details
```
GET /api/flights/1

Response:
{
  "success": true,
  "data": {
    "id": 1,
    "name": "New York",
    "price": 299.99,
    "description": "Flight to New York"
  }
}
```

#### Search Flights
```
GET /api/flights/search?destination=New

Response: (same as list)
```

### Hotels

Similar structure to flights:
- `GET /api/hotels` - List
- `GET /api/hotels/{id}` - Details
- `GET /api/hotels/search?location=...` - Search

### Bookings

#### Create Booking
```
POST /api/bookings
Authorization: Bearer token
Content-Type: application/json

{
  "customer_name": "John Doe",
  "customer_email": "john@example.com",
  "travel_date": "2024-06-01",
  "items": [
    {
      "item_type": "flight",
      "item_id": 1,
      "qty": 1,
      "price": 299.99
    }
  ]
}

Response:
{
  "success": true,
  "message": "Booking created successfully",
  "data": {
    "id": 1,
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "travel_date": "2024-06-01",
    "total": 299.99,
    "created_at": "2024-05-28 12:00:00"
  }
}
```

#### List User Bookings
```
GET /api/bookings
Authorization: Bearer token

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "customer_name": "John Doe",
      "customer_email": "john@example.com",
      "travel_date": "2024-06-01",
      "total": 299.99,
      "created_at": "2024-05-28 12:00:00"
    }
  ]
}
```

#### Get Booking Details
```
GET /api/bookings/1
Authorization: Bearer token

Response: (same as create response, includes items)
```

### Payments

#### Create Payment Session
```
POST /api/payments/create-session
Authorization: Bearer token
Content-Type: application/json

{
  "booking_id": 1,
  "amount": 299.99
}

Response:
{
  "success": true,
  "data": {
    "session_id": "session_...",
    "client_secret": "secret_...",
    "amount": 299.99,
    "currency": "USD"
  }
}
```

#### Confirm Payment
```
POST /api/payments/confirm
Authorization: Bearer token
Content-Type: application/json

{
  "payment_id": "session_...",
  "booking_id": 1
}

Response:
{
  "success": true,
  "message": "Payment confirmed",
  "payment_id": "session_..."
}
```

## Testing the API

### Using cURL

```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password123"}'

# Get flights
curl http://localhost:8000/api/flights

# Create booking (requires auth token)
curl -X POST http://localhost:8000/api/bookings \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "travel_date": "2024-06-01",
    "items": [{"item_type":"flight","item_id":1,"qty":1,"price":299.99}]
  }'
```

### Using Postman

1. Import the API endpoints into Postman
2. Set base URL to `http://localhost:8000`
3. Test each endpoint
4. Store the token from login and use in subsequent requests

### Using the Mobile App

The mobile app will automatically handle API calls. Just ensure:

1. Backend is running on the correct URL
2. `.env.local` has correct `EXPO_PUBLIC_API_URL`
3. Database is initialized with `php database/create_db.php`

## Troubleshooting

### 404 Errors

- Check `.htaccess` or nginx configuration for URL rewriting
- Verify `api/router.php` exists and is accessible
- Check server logs for rewrite errors

### 401 Unauthorized Errors

- Verify Bearer token is included in Authorization header
- Check token is valid and not expired
- Ensure `php.ini` has sessions enabled

### 500 Server Errors

- Check PHP error logs: `php -l api/router.php`
- Verify database connection in `inc/db.php`
- Ensure `inc/header.php` is properly set up

### CORS Issues

- Add `Access-Control-Allow-Origin: *` header
- If restricting origins, ensure mobile app URL is whitelisted
- Test with Postman first to isolate client issues

## Security Recommendations

1. **Use HTTPS in production** - Never use HTTP for authentication
2. **Validate input** - Always validate and sanitize user input
3. **Use prepared statements** - Already done with PDO prepared statements
4. **Rate limiting** - Implement rate limiting for login/signup
5. **Token expiration** - Implement token expiration (currently using PHP sessions)
6. **CORS restrictions** - Limit CORS to specific origins
7. **HTTPS enforcement** - Redirect HTTP to HTTPS

## Performance Tips

1. Add database indexes on frequently queried columns
2. Implement pagination for large result sets
3. Cache responses when appropriate
4. Use API versioning for backward compatibility
5. Monitor API response times

## Future Enhancements

- Implement JWT tokens instead of PHP sessions
- Add API rate limiting
- Implement caching headers
- Add pagination to list endpoints
- Add filtering and sorting parameters
- Implement API versioning (/v1/, /v2/)
- Add comprehensive API documentation (OpenAPI/Swagger)
- Implement API monitoring and analytics

## Support

For issues or questions about the API setup, refer to:
- PHP Documentation: https://www.php.net/docs.php
- PDO Guide: https://www.php.net/manual/en/book.pdo.php
- REST API Best Practices: https://restfulapi.net/
