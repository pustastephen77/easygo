<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/db.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Hotels — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <h1>Hotels</h1>
    <div class="grid">
        <?php
        // Load hotels from the DB
        $db = get_db();
        $stmt = $db->query('SELECT id, name, price, description FROM hotels ORDER BY id');
        $hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($hotels as $h): ?>
            <div class="card">
                <img src="assets/thumb<?= ($h['id'] % 3) + 1 ?>.svg" alt="<?= htmlspecialchars($h['name']) ?>" class="img">
                <h2><?= htmlspecialchars($h['name']) ?></h2>
                <p class="price">From $<?= number_format($h['price'], 2) ?> / night</p>
                <p class="desc"><?= htmlspecialchars($h['description'] ?? '') ?></p>
                <form method="post" action="cart.php?action=add&id=<?= $h['id'] ?>">
                    <label>Rooms <input type="number" name="qty" value="1" min="1"></label>
                    <button type="submit" class="btn">Book</button>
                    <a href="product.php?id=<?= $h['id'] ?>" class="link">View</a>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
