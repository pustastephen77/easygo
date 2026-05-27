<?php
// Minimal Stripe Checkout session creator using HTTP requests (no SDK).
// Requires STRIPE_SECRET_KEY environment variable to be set on the server.
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/db.php';

header('Content-Type: application/json');

$secret = getenv('STRIPE_SECRET_KEY') ?: ($_SERVER['STRIPE_SECRET_KEY'] ?? null);
if (!$secret) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: set STRIPE_SECRET_KEY environment variable']);
    exit;
}

// Build line items from the session cart
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    http_response_code(400);
    echo json_encode(['error'=>'Cart is empty']);
    exit;
}

$db = get_db();
$post = [];
$i = 0;
foreach ($cart as $id => $qty) {
    // try destinations, hotels, flights
    $row = null;
    foreach (['destinations','hotels','flights'] as $table) {
        $stmt = $db->prepare("SELECT id,name,price FROM $table WHERE id = :id LIMIT 1");
        $stmt->execute([':id'=>$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) break;
    }
    if (!$row) continue;
    // Stripe expects unit_amount in cents
    $unit = (int)round($row['price'] * 100);
    $post["line_items[$i][price_data][currency]"] = 'usd';
    $post["line_items[$i][price_data][product_data][name]"] = $row['name'];
    $post["line_items[$i][price_data][unit_amount]"] = $unit;
    $post["line_items[$i][quantity]"] = (int)$qty;
    $i++;
}

if ($i === 0) {
    http_response_code(400);
    echo json_encode(['error'=>'No valid items in cart']);
    exit;
}

// Success / cancel URLs (developer should update these in production)
$origin = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$origin .= '://'. ($_SERVER['HTTP_HOST'] ?? 'localhost');
$post['success_url'] = $origin . '/checkout.php?stripe_success=1&session_id={CHECKOUT_SESSION_ID}';
$post['cancel_url'] = $origin . '/checkout.php';
$post['mode'] = 'payment';

// Make request to Stripe API
$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERPWD, $secret . ':' );
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
$resp = curl_exec($ch);
$err = curl_error($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($resp === false) {
    http_response_code(500);
    echo json_encode(['error'=>'cURL error: '.$err]);
    exit;
}

$data = json_decode($resp, true);
if (!$data || ($code < 200 || $code >= 300)) {
    http_response_code(502);
    echo json_encode(['error'=>'Stripe API error','details'=>$data]);
    exit;
}

// Return the Checkout URL to the client
echo json_encode(['url'=>$data['url'] ?? $data['session'] ?? null, 'raw'=>$data]);

?>
