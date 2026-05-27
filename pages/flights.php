<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Flights — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <h1>Flights</h1>
    <div class="grid">
        <?php
        // Load flights from the DB
        $db = get_db();
        $stmt = $db->query('SELECT id, name, price, description FROM flights ORDER BY id');
        $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($flights as $f): ?>
            <div class="card">
                <img src="assets/thumb<?= ($f['id'] % 3) + 1 ?>.svg" alt="<?= htmlspecialchars($f['name']) ?>" class="img">
                <h2><?= htmlspecialchars($f['name']) ?></h2>
                <p class="price">From $<?= number_format($f['price'], 2) ?> / person</p>
                <p class="desc"><?= htmlspecialchars($f['description'] ?? '') ?></p>
                <form method="post" action="cart.php?action=add&id=<?= $f['id'] ?>">
                    <label>Passengers <input type="number" name="qty" value="1" min="1"></label>
                    <button type="submit" class="btn">Book</button>
                    <a href="product.php?id=<?= $f['id'] ?>" class="link">View</a>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
