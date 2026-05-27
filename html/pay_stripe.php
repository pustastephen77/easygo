<?php
// Stripe integration instructions / placeholder
require_once __DIR__ . '/inc/header.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Stripe Integration — Explorer Trips</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<?php include __DIR__ . '/inc/nav.php'; ?>
<main class="container">
  <h1>Stripe Integration (Placeholder)</h1>
  <p>This demo includes a placeholder page for Stripe Checkout integration.</p>
  <p>To integrate Stripe Checkout you would:</p>
  <ol>
    <li>Install stripe-php via Composer and add your Stripe secret key to server config.</li>
    <li>Create a server endpoint that creates a Checkout Session and returns the session id.</li>
    <li>On the client, call stripe.redirectToCheckout({ sessionId }) to send users to Stripe's hosted payment page.</li>
    <li>Implement webhooks to confirm payment and update the booking status.</li>
  </ol>
  <p>Because API keys and Composer are required, this page only documents the steps. I can add a fully working example if you want to provide test keys or allow me to add composer dependencies.</p>
</main>
<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
