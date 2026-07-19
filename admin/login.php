<?php
require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    header('Location: /PROJECT_02/admin/dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Enter your username and password.';
        } elseif (attempt_login($username, $password)) {
            header('Location: /PROJECT_02/admin/dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — LeadFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/PROJECT_02/assets/css/style.css">
</head>
<body class="page-login">
    <div class="login-shell">
        <a class="brand" href="/PROJECT_02/index.php">Lead<span>Flow</span></a>
        <form class="login-card" method="post" action="/PROJECT_02/admin/login.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <h1>Admin access</h1>
            <p class="muted">Sign in to manage leads, follow-ups, and conversions.</p>

            <?php if ($error): ?>
                <div class="alert alert-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <label>
                <span>Username</span>
                <input type="text" name="username" required autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>">
            </label>
            <label>
                <span>Password</span>
                <input type="password" name="password" required autocomplete="current-password">
            </label>

            <button type="submit" class="btn btn-primary btn-block">Sign in</button>
            <p class="hint">Default: <code>admin</code> / <code>admin123</code></p>
        </form>
    </div>
</body>
</html>
