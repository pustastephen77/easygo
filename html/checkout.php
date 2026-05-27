<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/products.php';
require_once __DIR__ . '/inc/db.php';

$cart = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // process booking with payment method
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $travel_date = trim($_POST['travel_date'] ?? '');
    $payment = $_POST['payment_method'] ?? '';

    $errors = [];
    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (empty($cart)) $errors[] = 'Cart is empty.';

    // payment validation
    if ($payment === 'credit_card') {
        $ccnum = preg_replace('/[^0-9]/','', $_POST['cc_number'] ?? '');
        $ccname = trim($_POST['cc_name'] ?? '');
        $ccexp = trim($_POST['cc_exp'] ?? '');
        $cccvc = trim($_POST['cc_cvc'] ?? '');
        if (strlen($ccnum) < 12) $errors[] = 'Enter a valid card number.';
        if ($ccname === '') $errors[] = 'Card holder name required.';
        if ($ccexp === '') $errors[] = 'Card expiry required.';
        if (!preg_match('/^[0-9]{3,4}$/', $cccvc)) $errors[] = 'CVC must be 3 or 4 digits.';
    } elseif ($payment === 'paypal') {
        $pp = trim($_POST['paypal_email'] ?? '');
        if ($pp === '' || !filter_var($pp, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid PayPal email required.';
    } elseif ($payment === 'gcash') {
        $gc = trim($_POST['gcash_number'] ?? '');
        if ($gc === '') $errors[] = 'GCash number required.';
    } else {
        $errors[] = 'Select a payment method.';
    }

    if (empty($errors)) {
        // compute total
        $order_total = 0;
        foreach ($cart as $id => $q) {
            // attempt to find in products, hotels, flights arrays
            $p = $products[$id] ?? null;
            if (!$p) {
                // try hotels_data and flights_data
                $hotels = [];
                $flights = [];
                if (file_exists(__DIR__ . '/hotels_data.php')) { require __DIR__ . '/hotels_data.php'; }
                if (file_exists(__DIR__ . '/flights_data.php')) { require __DIR__ . '/flights_data.php'; }
                $p = $hotels[$id] ?? $flights[$id] ?? null;
            }
            if (!$p) continue;
            $order_total += $p['price'] * $q;
        }

        // persist booking into DB if available
        try {
            $pdo = get_db();
            $pdo->beginTransaction();
            // include user_id if available (migration may not have run)
            $uid = null;
            if (function_exists('current_user') && ($u = current_user())) $uid = $u['id'] ?? null;
            // Try insert with user_id column; if it fails (old schema) fall back
            try {
                $ins = $pdo->prepare('INSERT INTO bookings (customer_name, customer_email, travel_date, total, user_id) VALUES (:name,:email,:date,:total,:user_id)');
                $ins->execute([':name'=>$name,':email'=>$email,':date'=>$travel_date,':total'=>$order_total,':user_id'=>$uid]);
            } catch (Exception $e) {
                $ins = $pdo->prepare('INSERT INTO bookings (customer_name, customer_email, travel_date, total) VALUES (:name,:email,:date,:total)');
                $ins->execute([':name'=>$name,':email'=>$email,':date'=>$travel_date,':total'=>$order_total]);
            }
            $booking_id = (int)$pdo->lastInsertId();
            $itemIns = $pdo->prepare('INSERT INTO booking_items (booking_id, item_type, item_id, qty, price) VALUES (:bid,:type,:iid,:qty,:price)');
            foreach ($cart as $id => $q) {
                $type = ($id >= 200) ? 'flight' : (($id >= 100) ? 'hotel' : 'destination');
                // price lookup
                $price = 0;
                if (isset($products[$id])) $price = $products[$id]['price'];
                else if (isset($hotels) && isset($hotels[$id])) $price = $hotels[$id]['price'];
                else if (isset($flights) && isset($flights[$id])) $price = $flights[$id]['price'];
                $itemIns->execute([':bid'=>$booking_id,':type'=>$type,':iid'=>$id,':qty'=>$q,':price'=>$price]);
            }
            $pdo->commit();
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            // non-fatal: continue but note in message
            $errors[] = 'Warning: could not persist booking: ' . $e->getMessage();
        }

        // clear cart
        unset($_SESSION['cart']);
        $success = true;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Booking — Checkout</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/inc/nav.php'; ?>
<main class="container">
    <h1>Checkout</h1>
    <?php if (!empty($success)): ?>
        <div class="notice success">Thank you <?=htmlspecialchars($name)?> — your booking for $<?=number_format($order_total,2)?> is received.</div>
        <p><a href="index.php">Browse more destinations</a></p>
    <?php else: ?>
        <?php if (!empty($errors)): ?><div class="notice error"><?=implode('<br>', array_map('htmlspecialchars', $errors))?></div><?php endif; ?>
        <form method="post" class="checkout-form" id="checkout-form">
            <label>Name <input name="name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>"></label>
            <label>Email <input name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>"></label>
            <label>Travel date <input type="date" name="travel_date" value="<?=htmlspecialchars($_POST['travel_date'] ?? '')?>"></label>
            <label>Notes <textarea name="address" placeholder="Optional notes or special requests"><?=htmlspecialchars($_POST['address'] ?? '')?></textarea></label>

            <h3>Payment</h3>
            <label><input type="radio" name="payment_method" value="credit_card" <?= (($_POST['payment_method'] ?? '')==='credit_card') ? 'checked' : '' ?>> Credit / Debit Card</label>
            <label><input type="radio" name="payment_method" value="paypal" <?= (($_POST['payment_method'] ?? '')==='paypal') ? 'checked' : '' ?>> PayPal</label>
            <label><input type="radio" name="payment_method" value="gcash" <?= (($_POST['payment_method'] ?? '')==='gcash') ? 'checked' : '' ?>> GCash</label>
            <label><input type="radio" name="payment_method" value="stripe" <?= (($_POST['payment_method'] ?? '')==='stripe') ? 'checked' : '' ?>> Stripe (Card redirect)</label>

            <div id="pm-credit" class="pm-group" style="display:none">
                <label>Card number <input name="cc_number" placeholder="4111 1111 1111 1111"></label>
                <label>Cardholder name <input name="cc_name"></label>
                <label>Expiry <input name="cc_exp" placeholder="MM/YY"></label>
                <label>CVC <input name="cc_cvc" placeholder="123"></label>
            </div>

            <div id="pm-paypal" class="pm-group" style="display:none">
                <label>PayPal email <input name="paypal_email" value="<?=htmlspecialchars($_POST['paypal_email'] ?? '')?>"></label>
            </div>

            <div id="pm-gcash" class="pm-group" style="display:none">
                <label>GCash number <input name="gcash_number" placeholder="0917xxxxxxx" value="<?=htmlspecialchars($_POST['gcash_number'] ?? '')?>"></label>
            </div>

            <button class="btn primary" type="submit" id="pay-btn">Confirm booking</button>
        </form>
            <script>
            // Intercept checkout form when Stripe selected; call server to create Checkout Session and redirect
            (function(){
                const form = document.getElementById('checkout-form');
                form.addEventListener('submit', function(e){
                    const formData = new FormData(form);
                    if (formData.get('payment_method') === 'stripe') {
                        e.preventDefault();
                        // call server endpoint to create a Stripe Checkout session
                        fetch('api/stripe_create_session.php', { method: 'POST' })
                            .then(r => r.json())
                            .then(data => {
                                if (data && data.url) {
                                    window.location.href = data.url;
                                } else {
                                    alert('Stripe checkout could not be created.');
                                }
                            }).catch(err => {
                                console.error(err);
                                alert('Error contacting payment server.');
                            });
                    }
                });
            })();
            </script>
        <h2>Order Summary</h2>
        <?php if (empty($cart)): ?><p>Your cart is empty.</p>
        <?php else:
            $subtotal = 0; ?>
            <ul class="order-summary">
            <?php foreach ($cart as $id => $q): $p = $products[$id] ?? null; if (!$p) continue; $line = $p['price']*$q; $subtotal += $line; ?>
                <li><?=htmlspecialchars($p['name'])?> × <?= $q ?> — $<?=number_format($line,2)?></li>
            <?php endforeach; ?>
            </ul>
            <p class="subtotal">Subtotal: $<?=number_format($subtotal,2)?></p>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
