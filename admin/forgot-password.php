<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
require dirname(__DIR__) . '/mail-service.php';

if (adminCount() === 0) {
    redirect('setup.php');
}
if (isAdmin()) {
    redirect('security.php');
}

$error = '';
$notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $statement = database()->prepare('SELECT id, email, mfa_secret FROM admins WHERE email = ? LIMIT 1');
    $statement->bind_param('s', $email);
    $statement->execute();
    $admin = $statement->get_result()->fetch_assoc();

    if (!$admin) {
        $notice = 'If that account exists and recovery is active, a code has been sent.';
    } elseif (empty($admin['mfa_secret'])) {
        $error = 'Password recovery is not active. Sign in and enable MFA from the Security page first.';
    } else {
        $rateLimit = database()->prepare(
            'SELECT id FROM password_resets WHERE admin_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 60 SECOND) LIMIT 1'
        );
        $rateLimit->bind_param('i', $admin['id']);
        $rateLimit->execute();
        if ($rateLimit->get_result()->fetch_assoc()) {
            $error = 'Please wait one minute before requesting another code.';
        } else {
            $delete = database()->prepare('DELETE FROM password_resets WHERE admin_id = ?');
            $delete->bind_param('i', $admin['id']);
            $delete->execute();

            $selector = bin2hex(random_bytes(32));
            $selectorHash = hash('sha256', $selector);
            $emailCode = (string)random_int(100000, 999999);
            $emailCodeHash = password_hash($emailCode, PASSWORD_DEFAULT);
            $requestIp = $_SERVER['REMOTE_ADDR'] ?? null;
            $insert = database()->prepare(
                'INSERT INTO password_resets (admin_id, selector_hash, email_code_hash, expires_at, request_ip)
                 VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), ?)'
            );
            $insert->bind_param('isss', $admin['id'], $selectorHash, $emailCodeHash, $requestIp);
            $insert->execute();

            $recipient = $admin['email'];
            $subject = 'KentechX password recovery code';
            $body = implode(PHP_EOL, [
                'A password reset was requested for your KentechX dashboard.',
                '',
                'Email verification code: ' . $emailCode,
                '',
                'This code expires in 10 minutes.',
                'You will also need the code from your authenticator app.',
                '',
                'If you did not request this, ignore this email.',
            ]);
            if (sendSiteEmail($recipient, $subject, $body)) {
                $_SESSION['password_reset_selector'] = $selector;
                redirect('recover-password.php');
            }

            $deleteFailed = database()->prepare('DELETE FROM password_resets WHERE selector_hash = ?');
            $deleteFailed->bind_param('s', $selectorHash);
            $deleteFailed->execute();
            $error = 'The email code could not be sent. Check the local SMTP configuration and try again.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recover KentechX Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="assets/admin.css" rel="stylesheet">
</head>
<body class="auth-page">
<div class="auth-card">
    <img class="auth-logo" src="../assets/images/kentechx-profile.jpeg" alt="">
    <h1>Forgot password?</h1>
    <p>We will email a short-lived code. Your authenticator code is also required.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($notice): ?><div class="alert alert-info"><?= e($notice) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <div class="mb-4"><label class="form-label" for="email">Administrator email</label><input class="form-control" id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
        <button class="btn btn-primary w-100" type="submit">Send recovery code</button>
    </form>
    <a class="auth-helper" href="login.php">Back to sign in</a>
</div>
</body>
</html>
