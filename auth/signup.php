<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/db.php';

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
            header('Location: /index.php');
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
    <link rel="stylesheet" href="/assets/styles.css">
    <style>.auth-form{max-width:420px;margin:1rem auto}</style>
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <h1>Sign up</h1>
    <?php if (!empty($errors)): ?><div class="notice error"><?=implode('<br>', array_map('htmlspecialchars',$errors))?></div><?php endif; ?>
    <form method="post" class="auth-form">
        <label>Name <input name="name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>"></label>
        <label>Email <input name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>"></label>
        <label>Password <input type="password" name="password"></label>
        <label>Confirm password <input type="password" name="password2"></label>
        <button class="btn primary" type="submit">Create account</button>
    </form>
    <p>Already have an account? <a href="/login.php">Log in</a></p>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
