<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';

$selector = (string)($_SESSION['password_reset_selector'] ?? '');
if ($selector === '') {
    redirect('forgot-password.php');
}
$selectorHash = hash('sha256', $selector);
$statement = database()->prepare(
    'SELECT pr.id, pr.admin_id, pr.email_code_hash, pr.attempts, a.mfa_secret
     FROM password_resets pr
     INNER JOIN admins a ON a.id = pr.admin_id
     WHERE pr.selector_hash = ? AND pr.used_at IS NULL AND pr.expires_at > NOW() AND pr.attempts < 5
     LIMIT 1'
);
$statement->bind_param('s', $selectorHash);
$statement->execute();
$reset = $statement->get_result()->fetch_assoc();
if (!$reset) {
    unset($_SESSION['password_reset_selector']);
    flash('danger', 'That recovery request has expired. Request a new code.');
    redirect('login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $emailCode = preg_replace('/\D/', '', (string)($_POST['email_code'] ?? '')) ?? '';
    $authenticatorCode = preg_replace('/\D/', '', (string)($_POST['authenticator_code'] ?? '')) ?? '';
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if (strlen($password) < 12) {
        $error = 'Use at least 12 characters for the new password.';
    } elseif ($password !== $confirmPassword) {
        $error = 'The new passwords do not match.';
    } else {
        $attempt = database()->prepare('UPDATE password_resets SET attempts = attempts + 1 WHERE id = ?');
        $attempt->bind_param('i', $reset['id']);
        $attempt->execute();

        $emailValid = strlen($emailCode) === 6 && password_verify($emailCode, $reset['email_code_hash']);
        $authenticatorValid = verifyTotp((string)$reset['mfa_secret'], $authenticatorCode);
        if (!$emailValid || !$authenticatorValid) {
            $error = 'One or both verification codes are incorrect.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            database()->begin_transaction();
            try {
                $update = database()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
                $update->bind_param('si', $passwordHash, $reset['admin_id']);
                $update->execute();
                $delete = database()->prepare('DELETE FROM password_resets WHERE admin_id = ?');
                $delete->bind_param('i', $reset['admin_id']);
                $delete->execute();
                database()->commit();
            } catch (Throwable $exception) {
                database()->rollback();
                throw $exception;
            }
            unset($_SESSION['password_reset_selector'], $_SESSION['admin_id'], $_SESSION['admin_name'], $_SESSION['admin_email']);
            session_regenerate_id(true);
            flash('success', 'Your password was changed. Sign in with the new password and authenticator code.');
            redirect('login.php');
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify KentechX Recovery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-card">
    <img class="auth-logo" src="../assets/images/kentechx-profile.jpeg" alt="">
    <h1>Verify your identity</h1>
    <p>Enter both verification factors, then choose a new password.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="row g-3 mb-3">
            <div class="col-md-6"><label class="form-label" for="email_code">Email code</label><input class="form-control code-input" id="email_code" name="email_code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required></div>
            <div class="col-md-6"><label class="form-label" for="authenticator_code">Authenticator code</label><input class="form-control code-input" id="authenticator_code" name="authenticator_code" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required></div>
        </div>
        <div class="mb-3"><label class="form-label" for="password">New password</label><input class="form-control" id="password" name="password" type="password" minlength="12" autocomplete="new-password" required></div>
        <div class="mb-4"><label class="form-label" for="confirm_password">Confirm new password</label><input class="form-control" id="confirm_password" name="confirm_password" type="password" minlength="12" autocomplete="new-password" required></div>
        <button class="btn btn-primary w-100" type="submit">Reset password securely</button>
    </form>
    <a class="auth-helper" href="forgot-password.php">Request another code</a>
</div>
</body>
</html>
