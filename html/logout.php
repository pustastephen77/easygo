<?php
require_once __DIR__ . '/inc/header.php';
// Clear session user and redirect home
unset($_SESSION['user']);
header('Location: index.php');
exit;
