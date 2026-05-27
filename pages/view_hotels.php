<?php
require_once __DIR__ . '/../inc/header.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>View Hotels — EasyGo</title>
  <link rel="stylesheet" href="assets/styles.css">
  <script defer src="assets/scripts.js"></script>
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
  <h1>Hotels</h1>
  <p>This page shows hotel options. Use the dynamic <a href="hotels.php">hotels.php</a> for server-driven listings.</p>
  <div class="grid">
    <article class="card">
      <img src="assets/placeholder.svg" alt="Seaside Resort" class="img" />
      <h3>Seaside Resort Hotel</h3>
      <p class="desc">Ocean-view room with breakfast included.</p>
      <p class="price">From $120 / night</p>
      <p><a class="btn" href="cart.php">View Cart</a></p>
    </article>
    <article class="card">
      <img src="assets/placeholder.svg" alt="Mountain Lodge" class="img" />
      <h3>Mountain Lodge</h3>
      <p class="desc">Cozy lodge with guided hikes.</p>
      <p class="price">From $95 / night</p>
      <p><a class="btn" href="cart.php">View Cart</a></p>
    </article>
    <article class="card">
      <img src="assets/placeholder.svg" alt="City Center Inn" class="img" />
      <h3>City Center Inn</h3>
      <p class="desc">Comfortable rooms near attractions.</p>
      <p class="price">From $85 / night</p>
      <p><a class="btn" href="cart.php">View Cart</a></p>
    </article>
  </div>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
