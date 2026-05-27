<?php
// Migration: add `users` table to booking.db if missing
$db = __DIR__ . DIRECTORY_SEPARATOR . 'booking.db';
if (!file_exists($db)) {
    echo "Database not found at $db\n";
    exit(1);
}
$pdo = new PDO('sqlite:' . $db);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = <<<'SQL'
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (datetime('now'))
);
SQL;

try {
    $pdo->exec($sql);
    echo "users table ensured.\n";
} catch (Exception $e) {
    echo "Error creating users table: " . $e->getMessage() . "\n";
    exit(1);
}
