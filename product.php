<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
$type = 'destination';
$back_url = 'index.php';

// Try to find in database
$db = get_db();
$stmt = $db->prepare('SELECT id, name, price, description FROM flights WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if ($product) {
    $type = 'flight';
    $back_url = 'flights.php';
    $unit = 'person';
} else {
    $stmt = $db->prepare('SELECT id, name, price, description FROM hotels WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($product) {
        $type = 'hotel';
        $back_url = 'hotels.php';
        $unit = 'night';
    } else {
        $stmt = $db->prepare('SELECT id, name, price, description FROM destinations WHERE id = ?');
        $stmt->execute([$id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($product) {
            $type = 'destination';
            $back_url = 'index.php';
            $unit = 'person';
        }
    }
}

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    echo "<p>Item not found.</p>";
    exit;
}

$icon = $type === 'flight' ? '✈️' : ($type === 'hotel' ? '🏨' : '🌍');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars($product['name']) ?> — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero" style="background: <?= $type === 'flight' ? 'var(--flight-gradient)' : ($type === 'hotel' ? 'var(--hotel-gradient)' : 'var(--bg-gradient)') ?>;">
    <h1><?= $icon ?> <?= htmlspecialchars($product['name']) ?></h1>
    <p class="lead">Book your <?= $type ?> now</p>
</div>

<main class="container">
    <a href="<?= $back_url ?>" class="link" style="display: inline-block; margin-bottom: 2rem;">← Back</a>
    <div class="product-detail">
        <div class="img large" style="background: <?= $type === 'flight' ? 'var(--flight-gradient)' : ($type === 'hotel' ? 'var(--hotel-gradient)' : 'var(--bg-gradient)') ?>;" aria-hidden="true"></div>
        <div class="meta" style="background: var(--card); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
            <h1 style="margin-bottom: 1rem;"><?= htmlspecialchars($product['name']) ?></h1>
            <p class="price" style="font-size: 2rem; margin: 1rem 0;">$<?= number_format($product['price'], 2) ?> / <?= $unit ?></p>
            <p style="color: var(--muted); font-size: 1.1rem; line-height: 1.8; margin: 1.5rem 0;"><?= htmlspecialchars($product['description'] ?? 'Amazing ' . $type . ' experience waiting for you') ?></p>
            <form method="post" action="cart.php?action=add&id=<?= $product['id'] ?>" style="margin-top: 2rem;">
                <label style="display: block; margin-bottom: 1rem; font-weight: 600;">
                    <?= $type === 'hotel' ? 'Rooms' : 'Passengers' ?>
                    <input type="number" name="qty" value="1" min="1" style="width: 100%; margin-top: 0.5rem;">
                </label>
                <button class="btn <?= $type === 'flight' ? 'flight-btn' : ($type === 'hotel' ? 'hotel-btn' : 'primary') ?>" type="submit" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                    <?= $icon ?> Book Now
                </button>
            </form>
        </div>
    </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
