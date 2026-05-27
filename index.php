<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>EasyGo — Your Travel Adventure Starts Here</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="page-index">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero">
    <h1>🌍 Discover Your Next Adventure</h1>
    <p class="lead">Book amazing flights to destinations worldwide and find the perfect hotels for your stay</p>
</div>

<main class="container">
    <div class="tab-nav">
        <a href="flights.php" class="flight-tab active">✈️ Flight Destinations</a>
        <a href="hotels.php" class="hotel-tab">🏨 Hotels & Stays</a>
    </div>

    <div class="section-header">
        <h2>✈️ Popular Flight Destinations</h2>
        <p>Explore amazing destinations around the world</p>
    </div>

    <div class="grid">
        <?php
        // Load flights from the database
        $db = get_db();
        $stmt = $db->query('SELECT id, name, price, description FROM flights ORDER BY id LIMIT 6');
        $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($flights)): ?>
            <p style="grid-column: 1/-1; text-align: center; color: var(--muted); padding: 2rem;">
                No flights available at the moment. Check back soon!
            </p>
        <?php else:
            foreach ($flights as $f): ?>
                <div class="card flight-card">
                    <div class="img"></div>
                    <div class="card-content">
                        <h2><?= htmlspecialchars($f['name']) ?></h2>
                        <p class="price">$<?= number_format($f['price'], 2) ?></p>
                        <p class="desc"><?= htmlspecialchars($f['description'] ?? 'Amazing flight destination') ?></p>
                        <form method="post" action="cart.php?action=add&id=<?= $f['id'] ?>">
                            <label>Passengers <input type="number" name="qty" value="1" min="1"></label>
                            <button type="submit" class="btn flight-btn">Book Flight</button>
                        </form>
                    </div>
                </div>
            <?php endforeach;
        endif; ?>
    </div>

    <div style="text-align: center; margin: 3rem 0;">
        <a href="flights.php" class="btn primary">View All Destinations →</a>
    </div>

    <div class="section-header" style="margin-top: 4rem;">
        <h2>🏨 Featured Hotels</h2>
        <p>Find the perfect accommodation for your journey</p>
    </div>

    <div class="grid">
        <?php
        // Load hotels from the database
        $stmt = $db->query('SELECT id, name, price, description FROM hotels ORDER BY id LIMIT 6');
        $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (empty($hotels)): ?>
            <p style="grid-column: 1/-1; text-align: center; color: var(--muted); padding: 2rem;">
                No hotels available at the moment. Check back soon!
            </p>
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
                            <button type="submit" class="btn hotel-btn">Book Hotel</button>
                        </form>
                    </div>
                </div>
            <?php endforeach;
        endif; ?>
    </div>

    <div style="text-align: center; margin: 3rem 0;">
        <a href="hotels.php" class="btn primary">View All Hotels →</a>
    </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
