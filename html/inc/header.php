<?php
// header bootstrap: start session and common helpers
if (session_status() === PHP_SESSION_NONE) session_start();

function cart_count(): int {
    return array_sum($_SESSION['cart'] ?? []);
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}
?>
