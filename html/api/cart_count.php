<?php
// Simple JSON endpoint that returns cart count
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
$cnt = array_sum($_SESSION['cart'] ?? []);
echo json_encode(['count' => (int)$cnt]);
