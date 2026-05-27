<?php
// Enhanced navigation with tabs for Destinations (Flights) and Hotels
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="site-header">
    <div class="container nav-inner">
        <a class="brand" href="index.php">✈️ EasyGo</a>
        <nav>
            <a href="index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="flights.php" class="flight-tab <?= $current_page === 'flights.php' ? 'active' : '' ?>">✈️ Destinations</a>
            <a href="hotels.php" class="hotel-tab <?= $current_page === 'hotels.php' ? 'active' : '' ?>">🏨 Hotels</a>
            <a href="cart.php">🛒 Cart (<span class="cart-count"><?= cart_count() ?></span>)</a>
            <?php if ($u = current_user()): ?>
                <span class="nav-user">👤 <?= htmlspecialchars($u['name']) ?></span>
                <a href="account.php">My Account</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Log in</a>
                <a href="signup.php">Sign up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
