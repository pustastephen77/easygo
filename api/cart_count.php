<?php
require_once __DIR__ . '/../inc/header.php';
header('Content-Type: application/json');
echo json_encode(['count' => array_sum($_SESSION['cart'] ?? [])]);
