<?php
// small navigation included on pages
?>
<header class="site-header">
    <div class="container nav-inner">
    <a class="brand" href="index.php">EasyGo</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="cart.php">Cart (<span class="cart-count"><?= cart_count() ?></span>)</a>
            <?php if ($u = current_user()): ?>
                <span class="nav-user">Hello, <?= htmlspecialchars($u['name']) ?></span>
                <a href="account.php">My account</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Log in</a>
                <a href="signup.php">Sign up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
