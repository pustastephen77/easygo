<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $errors[] = 'Email and password required';
    } else {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT id,name,email,password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email'=>$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Invalid email or password';
        } else {
            // Set session and redirect
            $_SESSION['user'] = ['id'=> (int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
            header('Location: index.php'); exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Log in — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="page-login">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero">
    <h1>🔐 Log In</h1>
    <p class="lead">Welcome back! Sign in to continue your journey</p>
</div>

<main class="container">
    <div class="checkout-form auth-form" style="max-width: 520px; margin: 2rem auto;">
        <?php if (!empty($errors)): ?>
            <div class="notice error"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
        <?php endif; ?>
        <form method="post" class="auth-form" style="margin-top: 1rem;">
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Email Address</span>
                <input name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="your@email.com" required autocomplete="email">
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Password</span>
                <input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
            </label>
            <button class="btn primary" type="submit" style="width: 100%; padding: 1.125rem; font-size: 1.1rem; margin-top: 0.5rem; font-weight: 700;">
                🔐 Log In
            </button>
        </form>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border);">
            <p style="color: var(--muted); margin-bottom: 0.75rem; font-size: 0.95rem;">
                Don't have an account?
            </p>
            <a href="signup.php" class="btn" style="width: 100%; background: var(--bg-secondary); border-color: var(--border);">
                ✨ Create New Account
            </a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
