<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

if (adminCount() > 0) {
    redirect('login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $error = 'Enter your name.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif (strlen($password) < 12) {
        $error = 'Use at least 12 characters for your password.';
    } elseif ($password !== $confirm) {
        $error = 'The passwords do not match.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $statement = database()->prepare(
                'INSERT INTO admins (singleton_key, name, email, password_hash) VALUES (1, ?, ?, ?)'
            );
            $statement->bind_param('sss', $name, $email, $hash);
            $statement->execute();
            flash('success', 'Administrator account created. Sign in to continue.');
            redirect('login.php');
        } catch (mysqli_sql_exception $exception) {
            if (adminCount() > 0) {
                redirect('login.php');
            }
            throw $exception;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set up KentechX Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-card">
    <img class="auth-logo" src="../assets/images/kentechx-profile.jpeg" alt="">
    <h1>Create your dashboard</h1>
    <p>This page closes automatically after the first administrator is created.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="mb-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" required value="<?= e($_POST['name'] ?? 'Kennedy Adosibe Awine') ?>"></div>
        <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" required value="<?= e($_POST['email'] ?? 'adosibeken@gmail.com') ?>"></div>
        <div class="mb-3"><label class="form-label" for="password">Password</label><input class="form-control" id="password" name="password" type="password" minlength="12" required></div>
        <div class="mb-4"><label class="form-label" for="confirm_password">Confirm password</label><input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="12" required></div>
        <button class="btn btn-primary w-100" type="submit">Create administrator</button>
    </form>
</div>
</body>
</html>
