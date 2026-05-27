<?php
// Create a SQLite database from schema.sql and seed.sql
$dir = __DIR__;
$dbFile = $dir . DIRECTORY_SEPARATOR . 'booking.db';
$schemaFile = $dir . DIRECTORY_SEPARATOR . 'schema.sql';
$seedFile = $dir . DIRECTORY_SEPARATOR . 'seed.sql';

try {
    if (!file_exists($schemaFile)) throw new Exception('Missing schema.sql');
    if (!file_exists($seedFile)) throw new Exception('Missing seed.sql');

    // Remove existing DB for a clean slate in demos
    if (file_exists($dbFile)) {
        unlink($dbFile);
        echo "Removed existing booking.db\n";
    }

    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $schema = file_get_contents($schemaFile);
    $seed = file_get_contents($seedFile);

    // Execute schema
    $pdo->exec($schema);
    echo "Schema applied.\n";

    // Execute seed statements; they may contain multiple statements
    // Split by semicolon and execute non-empty trimmed statements to be robust
    $stmts = array_filter(array_map('trim', explode(';', $seed)));
    foreach ($stmts as $s) {
        if ($s === '') continue;
        $pdo->exec($s);
    }
    echo "Seed data applied.\n";
    echo "Created DB: $dbFile\n";
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
    exit(1);
}
