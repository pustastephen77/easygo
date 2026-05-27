<?php
$db = __DIR__ . '/booking.db';
if (!file_exists($db)) {
    echo "Missing DB: $db\n"; exit(1);
}
$pdo = new PDO('sqlite:' . $db);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
echo "Tables in $db:\n";
foreach ($tables as $t) echo " - $t\n";

foreach (['destinations','hotels','flights','bookings','booking_items'] as $tbl) {
    $exists = in_array($tbl, $tables);
    if ($exists) {
        $cnt = (int)$pdo->query("SELECT COUNT(*) FROM $tbl")->fetchColumn();
        echo "$tbl: $cnt rows\n";
    } else {
        echo "$tbl: (missing)\n";
    }
}
