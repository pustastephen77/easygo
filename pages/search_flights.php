<?php
require_once __DIR__ . '/../inc/header.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Search Flights — EasyGo</title>
  <link rel="stylesheet" href="assets/styles.css">
  <script defer src="assets/scripts.js"></script>
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
  <h1>Search Flights</h1>
  <p>Use the dynamic <a href="flights.php">flights.php</a> for real listings; this is a static search mock.</p>
  <form>
    <label>From <input name="from" placeholder="City or airport"></label>
    <label>To <input name="to" placeholder="City or airport"></label>
    <label>Departure <input type="date" name="depart"></label>
    <label>Return <input type="date" name="return"></label>
    <button class="btn" type="submit">Search</button>
  </form>
  <p><a class="btn" href="cart.php">View Cart</a></p>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
