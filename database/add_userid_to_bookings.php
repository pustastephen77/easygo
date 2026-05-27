<?php
// Migration: add `user_id` column to bookings table if missing
$db = __DIR__ . DIRECTORY_SEPARATOR . 'booking.db';
if (!file_exists($db)) {
    echo "Database not found at $db\n";
    exit(1);
}
$pdo = new PDO('sqlite:' . $db);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$row = $pdo->query("PRAGMA table_info(bookings)")->fetchAll(PDO::FETCH_ASSOC);
$cols = array_column($row, 'name');
if (in_array('user_id', $cols)) {
    echo "user_id column already exists on bookings\n";
    exit(0);
}

try {
    $pdo->exec("ALTER TABLE bookings ADD COLUMN user_id INTEGER NULL DEFAULT NULL;");
    echo "Added user_id column to bookings\n";
} catch (Exception $e) {
    echo "Error adding user_id: " . $e->getMessage() . "\n";
    exit(1);
}
