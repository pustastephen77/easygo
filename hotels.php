<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Hotels & Stays — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="page-hotels">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero" style="background: var(--hotel-gradient);">
    <h1>🏨 Hotels & Stays</h1>
    <p class="lead">Find the perfect accommodation for your journey</p>
</div>

<main class="container">
    <div class="section-header">
        <h2>Featured Hotels</h2>
        <p>Comfortable and luxurious stays for every traveler</p>
    </div>

    <div class="grid">
        <?php
        // Load hotels from the DB
        $db = get_db();
        $stmt = $db->query('SELECT id, name, price, description FROM hotels ORDER BY id');
        $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($hotels)): ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem; background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow);">
                <p style="font-size: 1.2rem; color: var(--muted); margin-bottom: 1rem;">No hotels available at the moment.</p>
                <a href="index.php" class="btn primary">Return to Home</a>
            </div>
        <?php else:
            foreach ($hotels as $h): ?>
                <div class="card hotel-card">
                    <div class="img"></div>
                    <div class="card-content">
                        <h2><?= htmlspecialchars($h['name']) ?></h2>
                        <p class="price">$<?= number_format($h['price'], 2) ?>/night</p>
                        <p class="desc"><?= htmlspecialchars($h['description'] ?? 'Comfortable and luxurious stay') ?></p>
                        <form method="post" action="cart.php?action=add&id=<?= $h['id'] ?>">
                            <label>Rooms <input type="number" name="qty" value="1" min="1"></label>
                            <button type="submit" class="btn hotel-btn">🏨 Book Hotel</button>
                        </form>
                    </div>
                </div>
            <?php endforeach;
        endif; ?>
    </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
