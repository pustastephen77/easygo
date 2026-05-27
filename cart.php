<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';
$action = $_GET['action'] ?? null;

// Helper function to get item from database
function get_item($id) {
    $db = get_db();
    // Try flights first (typically id >= 200)
    $stmt = $db->prepare('SELECT id, name, price, description FROM flights WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['type'] = 'flight';
        $item['unit'] = 'person';
        return $item;
    }
    // Try hotels (typically id >= 100)
    $stmt = $db->prepare('SELECT id, name, price, description FROM hotels WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['type'] = 'hotel';
        $item['unit'] = 'night';
        return $item;
    }
    // Try destinations
    $stmt = $db->prepare('SELECT id, name, price, description FROM destinations WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($item) {
        $item['type'] = 'destination';
        $item['unit'] = 'person';
        return $item;
    }
    return null;
}

// Helper redirect
function _redirect($to = 'cart.php') {
    header('Location: ' . $to);
    exit;
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_GET['id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $item = get_item($id);
    if ($item) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
        $_SESSION['cart'][$id] += $qty;
    }
    _redirect('cart.php');
}

if ($action === 'remove') {
    $id = (int)($_GET['id'] ?? 0);
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    _redirect('cart.php');
}

if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['qty'] ?? [] as $id => $q) {
        $id = (int)$id; $q = max(0, (int)$q);
        if ($q === 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $q;
        }
    }
    _redirect('cart.php');
}

// Show cart
$cart = $_SESSION['cart'] ?? [];
$cart_items = [];
foreach ($cart as $id => $qty) {
    $item = get_item($id);
    if ($item) {
        $item['qty'] = $qty;
        $item['total'] = $item['price'] * $qty;
        $cart_items[] = $item;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Your Trip — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="page-cart">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero">
    <h1>🛒 Your Trip</h1>
    <p class="lead">Review and manage your bookings</p>
</div>

<main class="container">
    <?php if (empty($cart_items)): ?>
        <div class="empty-state">
            <p style="font-size: 2rem; margin-bottom: 0.5rem;">🛒</p>
            <p style="font-size: 1.75rem; color: var(--text); margin-bottom: 0.75rem; font-weight: 700;">Your trip is empty</p>
            <p style="font-size: 1.1rem; color: var(--muted); margin-bottom: 2.5rem;">Start planning your adventure by adding flights and hotels!</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="flights.php" class="btn flight-btn" style="padding: 1rem 2rem; font-size: 1.05rem;">✈️ Browse Destinations</a>
                <a href="hotels.php" class="btn hotel-btn" style="padding: 1rem 2rem; font-size: 1.05rem;">🏨 Browse Hotels</a>
            </div>
        </div>
    <?php else: ?>
        <form method="post" action="cart.php?action=update">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $subtotal = 0; 
                foreach ($cart_items as $item): 
                    $subtotal += $item['total'];
                    $type_icon = $item['type'] === 'flight' ? '✈️' : ($item['type'] === 'hotel' ? '🏨' : '🌍');
                    $type_label = ucfirst($item['type']);
                ?>
                    <tr>
                        <td>
                            <strong style="font-size: 1.1rem; color: var(--text);"><?= htmlspecialchars($item['name']) ?></strong>
                            <?php if (!empty($item['description'])): ?>
                                <p style="font-size: 0.85rem; color: var(--muted); margin-top: 0.25rem; margin-bottom: 0;"><?= htmlspecialchars(substr($item['description'], 0, 60)) ?><?= strlen($item['description']) > 60 ? '...' : '' ?></p>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: var(--bg-secondary); border-radius: var(--radius-sm); font-weight: 600; font-size: 0.9rem;">
                                <?= $type_icon ?> <?= $type_label ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-weight: 700; color: var(--text);">$<?= number_format($item['price'], 2) ?></span>
                            <span style="font-size: 0.85rem; color: var(--muted);">/<?= $item['unit'] ?></span>
                        </td>
                        <td>
                            <input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="0" style="width: 100px; text-align: center; font-weight: 600;">
                        </td>
                        <td>
                            <strong style="font-size: 1.2rem; color: var(--primary);">$<?= number_format($item['total'], 2) ?></strong>
                        </td>
                        <td>
                            <a class="btn small danger" href="cart.php?action=remove&id=<?= $item['id'] ?>" onclick="return confirm('Remove this item from your cart?')">🗑️ Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem; padding: 2rem; background: var(--bg-secondary); border-radius: var(--radius); border: 2px solid var(--border);">
                <div>
                    <p style="font-size: 1.1rem; color: var(--muted); margin-bottom: 0.5rem; font-weight: 600;">Subtotal</p>
                    <p class="subtotal" style="margin: 0; text-align: left;">$<?= number_format($subtotal, 2) ?></p>
                </div>
                <div class="cart-actions" style="margin: 0;">
                    <button class="btn" type="submit" style="padding: 1rem 2rem; font-weight: 700;">🔄 Update Cart</button>
                    <a class="btn primary" href="checkout.php" style="padding: 1rem 2rem; font-weight: 700;">💳 Proceed to Checkout →</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
