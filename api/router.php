<?php
require_once __DIR__ . '/../inc/db.php';
require_once __DIR__ . '/helpers.php';

// Route the request to appropriate handler
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($requestUri, '/'));

// Extract the resource and action from URL
// Expected format: /api/resource/action or /api/resource/id or /api/resource
$resource = $pathParts[2] ?? '';
$action = $pathParts[3] ?? '';

session_start();

try {
    switch ($resource) {
        case 'auth':
            handleAuthRequest($action);
            break;
        
        case 'flights':
            handleFlightsRequest($action);
            break;
        
        case 'hotels':
            handleHotelsRequest($action);
            break;
        
        case 'destinations':
            handleDestinationsRequest($action);
            break;
        
        case 'bookings':
            handleBookingsRequest($action);
            break;
        
        case 'payments':
            handlePaymentsRequest($action);
            break;
        
        case 'cart':
            handleCartRequest($action);
            break;
        
        default:
            sendError('Resource not found', 404);
    }
} catch (Exception $e) {
    sendError($e->getMessage(), 500);
}

// ============ Auth Handlers ============
function handleAuthRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];
    
    switch ($action) {
        case 'login':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            handleLogin();
            break;
        
        case 'signup':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            handleSignup();
            break;
        
        case 'logout':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            handleLogout();
            break;
        
        case 'me':
            if ($method !== 'GET') sendError('Method not allowed', 405);
            handleGetCurrentUser();
            break;
        
        default:
            sendError('Auth action not found', 404);
    }
}

function handleLogin() {
    $input = getJsonInput();
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';

    if (!$email || !$password) {
        sendError('Email and password required');
    }

    $db = get_db();
    $stmt = $db->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        sendError('Invalid email or password', 401);
    }

    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email']
    ];

    sendResponse([
        'success' => true,
        'message' => 'Login successful',
        'user' => $_SESSION['user'],
        'token' => session_id()
    ]);
}

function handleSignup() {
    $input = getJsonInput();
    $name = $input['name'] ?? '';
    $email = $input['email'] ?? '';
    $password = $input['password'] ?? '';

    if (!$name || !$email || !$password) {
        sendError('Name, email, and password required');
    }

    if (strlen($password) < 6) {
        sendError('Password must be at least 6 characters');
    }

    $db = get_db();
    
    // Check if user exists
    $stmt = $db->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        sendError('Email already exists', 409);
    }

    // Create new user
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $passwordHash]);

    $userId = $db->lastInsertId();

    $_SESSION['user'] = [
        'id' => (int)$userId,
        'name' => $name,
        'email' => $email
    ];

    sendResponse([
        'success' => true,
        'message' => 'Signup successful',
        'user' => $_SESSION['user'],
        'token' => session_id()
    ], 201);
}

function handleLogout() {
    session_destroy();
    sendResponse([
        'success' => true,
        'message' => 'Logout successful'
    ]);
}

function handleGetCurrentUser() {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    sendResponse([
        'success' => true,
        'user' => $_SESSION['user']
    ]);
}

// ============ Flights Handlers ============
function handleFlightsRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];

    if (empty($action)) {
        if ($method === 'GET') {
            handleGetFlights();
        } else {
            sendError('Method not allowed', 405);
        }
    } else if (is_numeric($action)) {
        handleGetFlightById((int)$action);
    } else if ($action === 'search') {
        handleSearchFlights();
    } else {
        sendError('Flight action not found', 404);
    }
}

function handleGetFlights() {
    $db = get_db();
    $stmt = $db->query('SELECT id, name, price, description FROM flights ORDER BY id');
    $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendResponse([
        'success' => true,
        'data' => $flights
    ]);
}

function handleGetFlightById($id) {
    $db = get_db();
    $stmt = $db->prepare('SELECT id, name, price, description FROM flights WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $flight = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$flight) {
        sendError('Flight not found', 404);
    }

    sendResponse([
        'success' => true,
        'data' => $flight
    ]);
}

function handleSearchFlights() {
    $destination = $_GET['destination'] ?? '';
    
    $db = get_db();
    $query = 'SELECT id, name, price, description FROM flights WHERE 1=1';
    $params = [];

    if ($destination) {
        $query .= ' AND name LIKE ?';
        $params[] = '%' . $destination . '%';
    }

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'data' => $flights
    ]);
}

// ============ Hotels Handlers ============
function handleHotelsRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];

    if (empty($action)) {
        if ($method === 'GET') {
            handleGetHotels();
        } else {
            sendError('Method not allowed', 405);
        }
    } else if (is_numeric($action)) {
        handleGetHotelById((int)$action);
    } else if ($action === 'search') {
        handleSearchHotels();
    } else {
        sendError('Hotel action not found', 404);
    }
}

function handleGetHotels() {
    $db = get_db();
    $stmt = $db->query('SELECT id, name, price, description FROM hotels ORDER BY id');
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendResponse([
        'success' => true,
        'data' => $hotels
    ]);
}

function handleGetHotelById($id) {
    $db = get_db();
    $stmt = $db->prepare('SELECT id, name, price, description FROM hotels WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $hotel = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$hotel) {
        sendError('Hotel not found', 404);
    }

    sendResponse([
        'success' => true,
        'data' => $hotel
    ]);
}

function handleSearchHotels() {
    $location = $_GET['location'] ?? '';
    
    $db = get_db();
    $query = 'SELECT id, name, price, description FROM hotels WHERE 1=1';
    $params = [];

    if ($location) {
        $query .= ' AND name LIKE ?';
        $params[] = '%' . $location . '%';
    }

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'data' => $hotels
    ]);
}

// ============ Destinations Handlers ============
function handleDestinationsRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];

    if (empty($action)) {
        if ($method === 'GET') {
            handleGetDestinations();
        } else {
            sendError('Method not allowed', 405);
        }
    } else if (is_numeric($action)) {
        handleGetDestinationById((int)$action);
    } else {
        sendError('Destination action not found', 404);
    }
}

function handleGetDestinations() {
    $db = get_db();
    $stmt = $db->query('SELECT id, name, price, description FROM destinations ORDER BY id');
    $destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    sendResponse([
        'success' => true,
        'data' => $destinations
    ]);
}

function handleGetDestinationById($id) {
    $db = get_db();
    $stmt = $db->prepare('SELECT id, name, price, description FROM destinations WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $destination = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$destination) {
        sendError('Destination not found', 404);
    }

    sendResponse([
        'success' => true,
        'data' => $destination
    ]);
}

// ============ Bookings Handlers ============
function handleBookingsRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];

    if (empty($action)) {
        if ($method === 'GET') {
            handleGetBookings();
        } else if ($method === 'POST') {
            handleCreateBooking();
        } else {
            sendError('Method not allowed', 405);
        }
    } else if (is_numeric($action)) {
        if ($method === 'GET') {
            handleGetBookingById((int)$action);
        } else {
            sendError('Method not allowed', 405);
        }
    } else {
        sendError('Booking action not found', 404);
    }
}

function handleGetBookings() {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    $db = get_db();
    $stmt = $db->prepare('SELECT id, customer_name, customer_email, travel_date, total, created_at FROM bookings WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$_SESSION['user']['id']]);
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

    sendResponse([
        'success' => true,
        'data' => $bookings
    ]);
}

function handleGetBookingById($id) {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    $db = get_db();
    $stmt = $db->prepare('SELECT id, customer_name, customer_email, travel_date, total, created_at FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->execute([$id, $_SESSION['user']['id']]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        sendError('Booking not found', 404);
    }

    // Get booking items
    $stmt = $db->prepare('SELECT id, booking_id, item_type, item_id, qty, price FROM booking_items WHERE booking_id = ?');
    $stmt->execute([$id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $booking['items'] = $items;

    sendResponse([
        'success' => true,
        'data' => $booking
    ]);
}

function handleCreateBooking() {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    $input = getJsonInput();
    $customerName = $input['customer_name'] ?? '';
    $customerEmail = $input['customer_email'] ?? '';
    $travelDate = $input['travel_date'] ?? '';
    $items = $input['items'] ?? [];

    if (!$customerName || !$customerEmail || !$travelDate || empty($items)) {
        sendError('Missing required fields');
    }

    $db = get_db();

    // Calculate total
    $total = 0;
    foreach ($items as $item) {
        $total += ($item['price'] ?? 0) * ($item['qty'] ?? 1);
    }

    // Create booking
    $stmt = $db->prepare('INSERT INTO bookings (user_id, customer_name, customer_email, travel_date, total, created_at) VALUES (?, ?, ?, ?, ?, datetime(\'now\'))');
    $stmt->execute([$_SESSION['user']['id'], $customerName, $customerEmail, $travelDate, $total]);
    $bookingId = $db->lastInsertId();

    // Add booking items
    foreach ($items as $item) {
        $stmt = $db->prepare('INSERT INTO booking_items (booking_id, item_type, item_id, qty, price) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $bookingId,
            $item['item_type'] ?? '',
            $item['item_id'] ?? 0,
            $item['qty'] ?? 1,
            $item['price'] ?? 0
        ]);
    }

    $booking = [
        'id' => (int)$bookingId,
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'travel_date' => $travelDate,
        'total' => $total,
        'created_at' => date('Y-m-d H:i:s')
    ];

    sendResponse([
        'success' => true,
        'message' => 'Booking created successfully',
        'data' => $booking
    ], 201);
}

// ============ Payments Handlers ============
function handlePaymentsRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($action) {
        case 'create-session':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            handleCreatePaymentSession();
            break;
        
        case 'confirm':
            if ($method !== 'POST') sendError('Method not allowed', 405);
            handleConfirmPayment();
            break;
        
        case 'methods':
            if ($method !== 'GET') sendError('Method not allowed', 405);
            handleGetPaymentMethods();
            break;
        
        default:
            sendError('Payment action not found', 404);
    }
}

function handleCreatePaymentSession() {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    $input = getJsonInput();
    $bookingId = $input['booking_id'] ?? 0;
    $amount = $input['amount'] ?? 0;

    if (!$bookingId || !$amount) {
        sendError('Missing required fields');
    }

    // In production, integrate with actual Stripe/PayPal API
    // For demo, return mock session
    $session = [
        'session_id' => 'session_' . uniqid(),
        'client_secret' => 'secret_' . uniqid(),
        'amount' => (float)$amount,
        'currency' => 'USD'
    ];

    sendResponse([
        'success' => true,
        'data' => $session
    ]);
}

function handleConfirmPayment() {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    $input = getJsonInput();
    $paymentId = $input['payment_id'] ?? '';
    $bookingId = $input['booking_id'] ?? 0;

    if (!$paymentId || !$bookingId) {
        sendError('Missing required fields');
    }

    // In production, verify payment with Stripe/PayPal
    // For demo, mark booking as paid
    $db = get_db();
    
    // Add payment record (you may need to create a payments table)
    // For now, just confirm the booking is valid
    $stmt = $db->prepare('SELECT id FROM bookings WHERE id = ? AND user_id = ?');
    $stmt->execute([$bookingId, $_SESSION['user']['id']]);
    
    if (!$stmt->fetch()) {
        sendError('Booking not found', 404);
    }

    sendResponse([
        'success' => true,
        'message' => 'Payment confirmed',
        'payment_id' => $paymentId
    ]);
}

function handleGetPaymentMethods() {
    if (empty($_SESSION['user'])) {
        sendError('Not authenticated', 401);
    }

    // Return available payment methods
    $methods = [
        [
            'id' => 'stripe',
            'name' => 'Stripe',
            'enabled' => true
        ],
        [
            'id' => 'paypal',
            'name' => 'PayPal',
            'enabled' => true
        ]
    ];

    sendResponse([
        'success' => true,
        'data' => $methods
    ]);
}

// ============ Cart Handlers ============
function handleCartRequest($action) {
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($action) {
        case 'count':
            if ($method !== 'GET') sendError('Method not allowed', 405);
            handleGetCartCount();
            break;
        
        default:
            sendError('Cart action not found', 404);
    }
}

function handleGetCartCount() {
    // Get from session or local storage (stored on client)
    $count = $_SESSION['cart_count'] ?? 0;
    
    sendResponse([
        'success' => true,
        'count' => (int)$count
    ]);
}
