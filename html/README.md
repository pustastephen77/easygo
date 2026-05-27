# Demo Travel Booking (PHP)

This is a minimal demo travel booking frontend using PHP sessions (no database).

How to run (requires PHP installed):

1. Open a terminal and change to this directory:

   cd html

2. Start PHP built-in server:

   php -S localhost:8000

3. Visit http://localhost:8000 in your browser.

Notes:
- This is a demo. Replace `products.php` (sample destinations) with real storage for production.
- No authentication or payment gateway included.
 - New sections: `hotels.php` and `flights.php` demonstrate hotels and flights listings.
 - Hotel IDs use range 100+, Flight IDs use range 200+ to avoid numeric ID collisions.
