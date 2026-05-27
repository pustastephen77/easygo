<?php
// Simple PDO SQLite connector used by pages that need DB access
function get_db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $dbFile = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'booking.db';
    if (!file_exists($dbFile)) {
        throw new RuntimeException('Database file not found: ' . $dbFile);
    }
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
