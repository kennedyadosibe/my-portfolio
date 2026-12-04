<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

if (adminCount() === 0) {
    redirect('setup.php');
}
if (isAdmin()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $authenticatorCode = trim((string)($_POST['authenticator_code'] ?? ''));
    $statement = database()->prepare('SELECT id, name, email, password_hash, mfa_secret FROM admins WHERE email = ? LIMIT 1');
    $statement->bind_param('s', $email);
    $statement->execute();
    $admin = $statement->get_result()->fetch_assoc();

    $mfaValid = $admin && (!$admin['mfa_secret'] || verifyTotp($admin['mfa_secret'], $authenticatorCode));
    if ($admin && password_verify($password, $admin['password_hash']) && $mfaValid) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        $_SESSION['admin_email'] = $admin['email'];
        $update = database()->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?');
        $update->bind_param('i', $_SESSION['admin_id']);
        $update->execute();
        redirect('index.php');
    }
    usleep(350000);
    $error = 'The email or password is incorrect.';
}
$loginFlash = pullFlash();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KentechX Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-card">
    <img class="auth-logo" src="../assets/images/kentechx-profile.jpeg" alt="">
    <h1>Welcome back</h1>
    <p>Sign in to manage KentechX.</p>
    <?php if ($loginFlash): ?><div class="alert alert-<?= e($loginFlash['type']) ?>"><?= e($loginFlash['message']) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" autocomplete="username" required></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
        <div class="mb-4"><label class="form-label" for="authenticator_code">Authenticator code <small class="text-secondary">(when enabled)</small></label><input class="form-control code-input" id="authenticator_code" name="authenticator_code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}"></div>
        <button class="btn btn-primary w-100" type="submit">Sign in</button>
    </form>
    <a class="auth-helper" href="forgot-password.php">Forgot your password?</a>
</div>
</body>
</html>
