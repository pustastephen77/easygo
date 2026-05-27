<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/db.php';

if (!($u = current_user())) {
    header('Location: /login.php'); exit;
}

$pdo = get_db();
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE user_id = :uid OR customer_email = :email ORDER BY created_at DESC');
$stmt->execute([':uid'=>$u['id'], ':email'=>$u['email']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

function items_for_booking($pdo, $booking_id){
    $s = $pdo->prepare('SELECT * FROM booking_items WHERE booking_id = :bid');
    $s->execute([':bid'=>$booking_id]);
    return $s->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Account — EasyGo</title>
    <link rel="stylesheet" href="/assets/styles.css">
    <style>.booking{background:#fff;padding:1rem;margin-bottom:1rem;border-radius:8px}</style>
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <h1>My Bookings</h1>
    <p>Hello, <?=htmlspecialchars($u['name'])?> (<?=htmlspecialchars($u['email'])?>)</p>
    <?php if (empty($bookings)): ?>
        <p>You have no bookings yet. <a href="/index.php">Browse destinations</a></p>
    <?php else: ?>
        <?php foreach ($bookings as $b): ?>
            <div class="booking">
                <strong>Booking #<?=htmlspecialchars($b['id'])?></strong>
                <div>Placed: <?=htmlspecialchars($b['created_at'])?> | Travel date: <?=htmlspecialchars($b['travel_date'] ?? '-')?></div>
                <div>Total: $<?=number_format($b['total'],2)?></div>
                <h4>Items</h4>
                <ul>
                <?php foreach (items_for_booking($pdo, $b['id']) as $it): ?>
                    <li><?=htmlspecialchars($it['item_type'])?> #<?=htmlspecialchars($it['item_id'])?> × <?=htmlspecialchars($it['qty'])?> — $<?=number_format($it['price'],2)?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
