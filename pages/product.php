<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../data/products.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $products[$id] ?? null;
if (!$product) {
    header('HTTP/1.0 404 Not Found');
    echo "<p>Product not found.</p>";
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=htmlspecialchars($product['name'])?> — Destinations</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <a href="index.php" class="link">← Back to destinations</a>
    <div class="product-detail">
        <div class="img large" aria-hidden="true"></div>
        <div class="meta">
            <h1><?=htmlspecialchars($product['name'])?></h1>
            <p class="price">From $<?=number_format($product['price'],2)?> / person</p>
            <p><?=htmlspecialchars($product['desc'])?></p>
            <form method="post" action="cart.php?action=add&id=<?= $product['id'] ?>">
                <label>Passengers <input type="number" name="qty" value="1" min="1"></label>
                <button class="btn" type="submit">Book</button>
            </form>
        </div>
    </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
