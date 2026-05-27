<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';

if (!($u = current_user())) {
    header('Location: login.php'); exit;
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
<?php
// Helper to get item name
function get_item_name($pdo, $type, $id) {
    $table = $type === 'flight' ? 'flights' : ($type === 'hotel' ? 'hotels' : 'destinations');
    $stmt = $pdo->prepare("SELECT name FROM $table WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['name'] : "$type #$id";
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>My Account — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero">
    <h1>👤 My Account</h1>
    <p class="lead">Manage your bookings and travel plans</p>
</div>

<main class="container">
    <div style="background: var(--card); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 2rem;">
        <h2 style="margin-bottom: 0.5rem;">Welcome, <?= htmlspecialchars($u['name']) ?>!</h2>
        <p style="color: var(--muted);"><?= htmlspecialchars($u['email']) ?></p>
    </div>

    <h2 style="margin: 2rem 0 1rem;">My Bookings</h2>
    <?php if (empty($bookings)): ?>
        <div style="text-align: center; padding: 4rem 2rem; background: var(--card); border-radius: var(--radius); box-shadow: var(--shadow);">
            <p style="font-size: 1.5rem; color: var(--muted); margin-bottom: 1.5rem;">You have no bookings yet</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="flights.php" class="btn flight-btn">✈️ Browse Destinations</a>
                <a href="hotels.php" class="btn hotel-btn">🏨 Browse Hotels</a>
            </div>
        </div>
    <?php else: ?>
        <div style="display: grid; gap: 1.5rem;">
            <?php foreach ($bookings as $b): ?>
                <div style="background: var(--card); padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow); border-left: 4px solid var(--primary);">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                        <div>
                            <h3 style="margin: 0 0 0.5rem; color: var(--primary);">Booking #<?= htmlspecialchars($b['id']) ?></h3>
                            <p style="color: var(--muted); margin: 0.25rem 0;">
                                <strong>Placed:</strong> <?= htmlspecialchars($b['created_at']) ?>
                            </p>
                            <?php if ($b['travel_date']): ?>
                                <p style="color: var(--muted); margin: 0.25rem 0;">
                                    <strong>Travel Date:</strong> <?= htmlspecialchars($b['travel_date']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                        <div style="text-align: right;">
                            <p class="price" style="font-size: 1.75rem; margin: 0;">$<?= number_format($b['total'], 2) ?></p>
                        </div>
                    </div>
                    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                        <h4 style="margin-bottom: 1rem; color: var(--text);">Items:</h4>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <?php foreach (items_for_booking($pdo, $b['id']) as $it): 
                                $icon = $it['item_type'] === 'flight' ? '✈️' : ($it['item_type'] === 'hotel' ? '🏨' : '🌍');
                                $item_name = get_item_name($pdo, $it['item_type'], $it['item_id']);
                            ?>
                                <li style="padding: 0.75rem; background: var(--card-hover); border-radius: var(--radius-sm); margin-bottom: 0.5rem;">
                                    <?= $icon ?> <strong><?= htmlspecialchars($item_name) ?></strong> 
                                    × <?= htmlspecialchars($it['qty']) ?> 
                                    — $<?= number_format($it['price'], 2) ?> each
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
