<?php
require_once __DIR__ . '/inc/header.php';
require_once __DIR__ . '/inc/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($name === '') $errors[] = 'Name required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if ($password === '' || strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    if ($password !== $password2) $errors[] = 'Passwords do not match';

    if (empty($errors)) {
        $pdo = get_db();
        // Check existing
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare('INSERT INTO users (name,email,password_hash) VALUES (:name,:email,:hash)');
            $ins->execute([':name'=>$name,':email'=>$email,':hash'=>$hash]);
            $id = (int)$pdo->lastInsertId();
            // Log in
            $_SESSION['user'] = ['id'=>$id,'name'=>$name,'email'=>$email];
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign up — EasyGo</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="page-signup">
<?php include __DIR__ . '/inc/nav.php'; ?>

<div class="hero">
    <h1>✨ Create Account</h1>
    <p class="lead">Join EasyGo and start planning your perfect trip</p>
</div>

<main class="container">
    <div class="checkout-form auth-form" style="max-width: 520px; margin: 2rem auto;">
        <?php if (!empty($errors)): ?>
            <div class="notice error"><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div>
        <?php endif; ?>
        <form method="post" class="auth-form" style="margin-top: 1rem;">
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Full Name</span>
                <input name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" placeholder="John Doe" required autocomplete="name">
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Email Address</span>
                <input name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="your@email.com" required autocomplete="email">
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Password</span>
                <input type="password" name="password" placeholder="At least 6 characters" required autocomplete="new-password" minlength="6">
            </label>
            <label>
                <span style="display: block; margin-bottom: 0.5rem; font-size: 0.9rem; color: var(--muted);">Confirm Password</span>
                <input type="password" name="password2" placeholder="Re-enter your password" required autocomplete="new-password" minlength="6">
            </label>
            <button class="btn primary" type="submit" style="width: 100%; padding: 1.125rem; font-size: 1.1rem; margin-top: 0.5rem; font-weight: 700;">
                ✨ Create Account
            </button>
        </form>
        <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border);">
            <p style="color: var(--muted); margin-bottom: 0.75rem; font-size: 0.95rem;">
                Already have an account?
            </p>
            <a href="login.php" class="btn" style="width: 100%; background: var(--bg-secondary); border-color: var(--border);">
                🔐 Log In
            </a>
        </div>
    </div>
</main>

<?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
