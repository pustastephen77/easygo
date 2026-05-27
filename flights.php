<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Flight Destinations — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="page-flights">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero" style="background: var(--flight-gradient);">
    <h1>✈️ Flight Destinations</h1>
    <p class="lead">Discover amazing destinations around the world</p>
</div>

<main class="container">
    <div class="section-header">
        <h2>Choose Your Destination</h2>
        <p>Book flights to incredible places worldwide</p>
    </div>

    <div class="grid">
        <?php
        // Load flights from the DB
        $db = get_db();
        $stmt = $db->query('SELECT id, name, price, description FROM flights ORDER BY id');
        $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($flights)): ?>
            <div style="grid-column: 1/-1; text-align: center; padding: 3rem; background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow);">
                <p style="font-size: 1.2rem; color: var(--muted); margin-bottom: 1rem;">No flights available at the moment.</p>
                <a href="index.php" class="btn primary">Return to Home</a>
            </div>
        <?php else:
            foreach ($flights as $f): ?>
                <div class="card flight-card">
                    <div class="img"></div>
                    <div class="card-content">
                        <h2><?= htmlspecialchars($f['name']) ?></h2>
                        <p class="price">$<?= number_format($f['price'], 2) ?></p>
                        <p class="desc"><?= htmlspecialchars($f['description'] ?? 'Amazing flight destination waiting for you') ?></p>
                        <form method="post" action="cart.php?action=add&id=<?= $f['id'] ?>">
                            <label>Passengers <input type="number" name="qty" value="1" min="1"></label>
                            <button type="submit" class="btn flight-btn">✈️ Book Flight</button>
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
