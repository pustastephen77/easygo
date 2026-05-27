<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';

// Helper function to get item from database
function get_cart_item($id) {
    $db = get_db();
    // Try flights first
    $stmt = $db->prepare('SELECT id, name, price, description FROM flights WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['type'] = 'flight';
        return $item;
    }
    // Try hotels
    $stmt = $db->prepare('SELECT id, name, price, description FROM hotels WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['type'] = 'hotel';
        return $item;
    }
    // Try destinations
    $stmt = $db->prepare('SELECT id, name, price, description FROM destinations WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['type'] = 'destination';
        return $item;
    }
    return null;
}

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
        // compute total using database lookup
        $order_total = 0;
        foreach ($cart as $id => $q) {
            $item = get_cart_item($id);
            if (!$item) continue;
            $order_total += $item['price'] * $q;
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
                $item = get_cart_item($id);
                if (!$item) continue;
                $itemIns->execute([':bid'=>$booking_id,':type'=>$item['type'],':iid'=>$id,':qty'=>$q,':price'=>$item['price']]);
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
<body class="page-checkout">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero">
    <h1>💳 Checkout</h1>
    <p class="lead">Complete your booking and secure your travel plans</p>
</div>

<main class="container">
    <?php if (!empty($success)): ?>
        <div class="notice success">Thank you <?=htmlspecialchars($name)?> — your booking for $<?=number_format($order_total,2)?> is received.</div>
        <p><a href="index.php">Browse more destinations</a></p>
    <?php else: ?>
        <?php if (!empty($errors)): ?><div class="notice error"><?=implode('<br>', array_map('htmlspecialchars', $errors))?></div><?php endif; ?>
        <form method="post" class="checkout-form" id="checkout-form">
            <h3 style="margin-top: 0; margin-bottom: 1.5rem; font-size: 1.5rem; color: var(--text); font-weight: 800;">📋 Booking Information</h3>
            
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Full Name</span>
                <input name="name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>" placeholder="John Doe" required autocomplete="name">
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Email Address</span>
                <input name="email" type="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" placeholder="your@email.com" required autocomplete="email">
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Travel Date</span>
                <input type="date" name="travel_date" value="<?=htmlspecialchars($_POST['travel_date'] ?? '')?>" required>
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Special Requests or Notes</span>
                <textarea name="address" placeholder="Optional notes or special requests" rows="4" style="resize: vertical; min-height: 100px;"><?=htmlspecialchars($_POST['address'] ?? '')?></textarea>
            </label>

            <h3>💳 Payment Method</h3>
            <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1rem;">
                <label style="margin-bottom: 0;">
                    <input type="radio" name="payment_method" value="credit_card" <?= (($_POST['payment_method'] ?? '')==='credit_card') ? 'checked' : '' ?>> 
                    <span style="font-weight: 600;">💳 Credit / Debit Card</span>
                </label>
                <label style="margin-bottom: 0;">
                    <input type="radio" name="payment_method" value="paypal" <?= (($_POST['payment_method'] ?? '')==='paypal') ? 'checked' : '' ?>> 
                    <span style="font-weight: 600;">🅿️ PayPal</span>
                </label>
                <label style="margin-bottom: 0;">
                    <input type="radio" name="payment_method" value="gcash" <?= (($_POST['payment_method'] ?? '')==='gcash') ? 'checked' : '' ?>> 
                    <span style="font-weight: 600;">📱 GCash</span>
                </label>
                <label style="margin-bottom: 0;">
                    <input type="radio" name="payment_method" value="stripe" <?= (($_POST['payment_method'] ?? '')==='stripe') ? 'checked' : '' ?>> 
                    <span style="font-weight: 600;">💳 Stripe (Secure Card Payment)</span>
                </label>
            </div>

            <div id="pm-credit" class="pm-group" style="display:none">
                <h4 style="margin: 0 0 1rem; font-size: 1.1rem; font-weight: 700; color: var(--text);">Card Details</h4>
                <label>
                    <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Card Number</span>
                    <input name="cc_number" placeholder="4111 1111 1111 1111" autocomplete="cc-number">
                </label>
                <label>
                    <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Cardholder Name</span>
                    <input name="cc_name" placeholder="John Doe" autocomplete="cc-name">
                </label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <label>
                        <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Expiry</span>
                        <input name="cc_exp" placeholder="MM/YY" autocomplete="cc-exp">
                    </label>
                    <label>
                        <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">CVC</span>
                        <input name="cc_cvc" placeholder="123" autocomplete="cc-csc">
                    </label>
                </div>
            </div>

            <div id="pm-paypal" class="pm-group" style="display:none">
                <h4 style="margin: 0 0 1rem; font-size: 1.1rem; font-weight: 700; color: var(--text);">PayPal Information</h4>
                <label>
                    <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">PayPal Email</span>
                    <input name="paypal_email" type="email" value="<?=htmlspecialchars($_POST['paypal_email'] ?? '')?>" placeholder="your@email.com" autocomplete="email">
                </label>
            </div>

            <div id="pm-gcash" class="pm-group" style="display:none">
                <h4 style="margin: 0 0 1rem; font-size: 1.1rem; font-weight: 700; color: var(--text);">GCash Information</h4>
                <label>
                    <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">GCash Mobile Number</span>
                    <input name="gcash_number" placeholder="0917xxxxxxx" value="<?=htmlspecialchars($_POST['gcash_number'] ?? '')?>" type="tel">
                </label>
            </div>

            <button class="btn primary" type="submit" id="pay-btn" style="width: 100%; padding: 1.25rem; font-size: 1.15rem; margin-top: 1.5rem; font-weight: 800;">
                ✅ Confirm Booking
            </button>
        </form>
        <script>
        // Handle payment method selection
        (function(){
            const form = document.getElementById('checkout-form');
            const paymentMethods = form.querySelectorAll('input[name="payment_method"]');
            const pmCredit = document.getElementById('pm-credit');
            const pmPaypal = document.getElementById('pm-paypal');
            const pmGcash = document.getElementById('pm-gcash');
            
            function togglePaymentFields() {
                const selected = form.querySelector('input[name="payment_method"]:checked');
                if (!selected) return;
                
                // Hide all payment method fields
                pmCredit.style.display = 'none';
                pmPaypal.style.display = 'none';
                pmGcash.style.display = 'none';
                
                // Show selected payment method field
                switch(selected.value) {
                    case 'credit_card':
                        pmCredit.style.display = 'block';
                        break;
                    case 'paypal':
                        pmPaypal.style.display = 'block';
                        break;
                    case 'gcash':
                        pmGcash.style.display = 'block';
                        break;
                }
            }
            
            // Add event listeners to payment method radios
            paymentMethods.forEach(radio => {
                radio.addEventListener('change', togglePaymentFields);
            });
            
            // Initialize on page load
            togglePaymentFields();
            
            // Intercept checkout form when Stripe selected; call server to create Checkout Session and redirect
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
        <div style="margin-top: 3rem;">
            <h2 style="margin-bottom: 1.5rem; color: var(--text); font-size: 1.75rem; font-weight: 800; padding-bottom: 0.75rem; border-bottom: 2px solid var(--border);">📦 Order Summary</h2>
            <?php if (empty($cart)): ?>
                <p style="color: var(--muted);">Your cart is empty.</p>
            <?php else:
                $subtotal = 0;
                // Load items from database
                require_once __DIR__ . '/inc/db.php';
                $db = get_db();
                $summary_items = [];
                foreach ($cart as $id => $q) {
                    // Try flights
                    $stmt = $db->prepare('SELECT id, name, price FROM flights WHERE id = ?');
                    $stmt->execute([$id]);
                    $item = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($item) {
                        $item['type'] = 'flight';
                        $item['qty'] = $q;
                        $summary_items[] = $item;
                        continue;
                    }
                    // Try hotels
                    $stmt = $db->prepare('SELECT id, name, price FROM hotels WHERE id = ?');
                    $stmt->execute([$id]);
                    $item = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($item) {
                        $item['type'] = 'hotel';
                        $item['qty'] = $q;
                        $summary_items[] = $item;
                        continue;
                    }
                    // Try destinations
                    $stmt = $db->prepare('SELECT id, name, price FROM destinations WHERE id = ?');
                    $stmt->execute([$id]);
                    $item = $stmt->fetch(PDO::FETCH_ASSOC);
                    if ($item) {
                        $item['type'] = 'destination';
                        $item['qty'] = $q;
                        $summary_items[] = $item;
                    }
                }
            ?>
                <ul class="order-summary">
                <?php foreach ($summary_items as $item): 
                    $line = $item['price'] * $item['qty'];
                    $subtotal += $line;
                    $icon = $item['type'] === 'flight' ? '✈️' : ($item['type'] === 'hotel' ? '🏨' : '🌍');
                ?>
                    <li><?= $icon ?> <?= htmlspecialchars($item['name']) ?> × <?= $item['qty'] ?> — $<?= number_format($line, 2) ?></li>
                <?php endforeach; ?>
                </ul>
                <p class="subtotal">Subtotal: $<?= number_format($subtotal, 2) ?></p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
