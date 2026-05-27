<?php
require_once __DIR__ . '/../inc/header.php';
require_once __DIR__ . '/../inc/db.php';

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
            header('Location: /index.php'); exit;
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
    <link rel="stylesheet" href="/assets/styles.css">
    <style>.auth-form{max-width:420px;margin:1rem auto}</style>
</head>
<body>
<?php include __DIR__ . '/../inc/nav.php'; ?>
<main class="container">
    <h1>Log in</h1>
    <?php if (!empty($errors)): ?><div class="notice error"><?=implode('<br>', array_map('htmlspecialchars',$errors))?></div><?php endif; ?>
    <form method="post" class="auth-form">
        <label>Email <input name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>"></label>
        <label>Password <input type="password" name="password"></label>
        <button class="btn primary" type="submit">Log in</button>
    </form>
    <p>No account? <a href="/signup.php">Create one</a></p>
</main>
<?php include __DIR__ . '/../inc/footer.php'; ?>
</body>
</html>
