<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../data/products.php';
$action = $_GET['action'] ?? null;
// helper redirect
function _redirect($to = 'cart.php') {
    header('Location: ' . $to);
    exit;
}
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_GET['id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    if (isset($products[$id])) {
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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Your Trip — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <h1>Your Trip</h1>
    <?php if (empty($cart)): ?>
        <p>Your trip is empty. <a href="index.php">Browse destinations</a>.</p>
    <?php else: ?>
        <form method="post" action="cart.php?action=update">
            <table class="cart-table">
                <thead><tr><th>Destination</th><th>Price/person</th><th>Passengers</th><th>Total</th><th></th></tr></thead>
                <tbody>
                <?php $subtotal = 0; foreach ($cart as $id => $qty):
                    $p = $products[$id] ?? null; if (!$p) continue;
                    $line = $p['price'] * $qty; $subtotal += $line;
                ?>
                    <tr>
                        <td><?=htmlspecialchars($p['name'])?></td>
                        <td>$<?=number_format($p['price'],2)?></td>
                        <td><input type="number" name="qty[<?= $id ?>]" value="<?= $qty ?>" min="0"></td>
                        <td>$<?=number_format($line,2)?></td>
                        <td><a class="btn small" href="cart.php?action=remove&id=<?= $id ?>">Remove</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-actions">
                <button class="btn" type="submit">Update booking</button>
                <a class="btn primary" href="checkout.php">Proceed to booking</a>
            </div>
            <p class="subtotal">Total: $<?=number_format($subtotal,2)?></p>
        </form>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
