<?php
// PayPal integration instructions / placeholder
require_once __DIR__ . '/inc/header.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>PayPal Integration — Explorer Trips</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/inc/nav.php'; ?>
<main class="container">
  <h1>PayPal Integration (Placeholder)</h1>
  <p>This demo provides a stub page describing how to integrate PayPal Orders API or Smart Payment Buttons.</p>
  <ol>
    <li>Create a PayPal developer app and obtain client ID / secret.</li>
    <li>Use PayPal JS SDK on the client with your client ID, render buttons, and call your server to create an order.</li>
    <li>On payment approval, capture the order server-side and update the booking in your DB.</li>
  </ol>
  <p>Tell me if you want a working sandbox example; I can add server endpoints and client integration (requires client id/secret configuration).</p>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
