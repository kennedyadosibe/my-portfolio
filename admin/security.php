<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

$adminId = (int)$_SESSION['admin_id'];
$statement = database()->prepare('SELECT email, password_hash, mfa_secret FROM admins WHERE id = ? LIMIT 1');
$statement->bind_param('i', $adminId);
$statement->execute();
$admin = $statement->get_result()->fetch_assoc();
if (!$admin) {
    $_SESSION = [];
    session_destroy();
    redirect('login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = (string)($_POST['action'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $code = trim((string)($_POST['authenticator_code'] ?? ''));

    if (!password_verify($password, $admin['password_hash'])) {
        $error = 'Your current password is incorrect.';
    } elseif ($action === 'enable') {
        $pendingSecret = (string)($_SESSION['pending_mfa_secret'] ?? '');
        if ($pendingSecret === '' || !verifyTotp($pendingSecret, $code)) {
            $error = 'Enter the current six-digit code from your authenticator app.';
        } else {
            $update = database()->prepare('UPDATE admins SET mfa_secret = ? WHERE id = ?');
            $update->bind_param('si', $pendingSecret, $adminId);
            $update->execute();
            unset($_SESSION['pending_mfa_secret']);
            flash('success', 'Multi-factor authentication is active.');
            redirect('security.php');
        }
    } elseif ($action === 'disable') {
        if (!$admin['mfa_secret'] || !verifyTotp($admin['mfa_secret'], $code)) {
            $error = 'Enter the current six-digit code from your authenticator app.';
        } else {
            $update = database()->prepare('UPDATE admins SET mfa_secret = NULL WHERE id = ?');
            $update->bind_param('i', $adminId);
            $update->execute();
            $delete = database()->prepare('DELETE FROM password_resets WHERE admin_id = ?');
            $delete->bind_param('i', $adminId);
            $delete->execute();
            unset($_SESSION['pending_mfa_secret']);
            flash('success', 'Multi-factor authentication has been disabled.');
            redirect('security.php');
        }
    }
}

$mfaEnabled = !empty($admin['mfa_secret']);
if (!$mfaEnabled && empty($_SESSION['pending_mfa_secret'])) {
    $_SESSION['pending_mfa_secret'] = generateMfaSecret();
}
$pendingSecret = (string)($_SESSION['pending_mfa_secret'] ?? '');
$accountLabel = 'KentechX:' . $admin['email'];
$authenticatorUri = 'otpauth://totp/' . rawurlencode($accountLabel)
    . '?secret=' . rawurlencode($pendingSecret)
    . '&issuer=KentechX&algorithm=SHA1&digits=6&period=30';

$pageTitle = 'Security';
require __DIR__ . '/_header.php';
?>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="row g-4">
    <div class="col-xl-7">
        <section class="admin-card">
            <div class="section-heading">
                <div>
                    <h2>Recovery authentication</h2>
                    <small class="text-secondary">Protect sign-in and password recovery with an authenticator app.</small>
                </div>
            </div>
            <?php if ($mfaEnabled): ?>
                <div class="security-status mb-4">
                    <i class="bi bi-shield-check"></i>
                    <div><strong class="d-block">Multi-factor authentication is active</strong><small class="text-secondary">Your password and authenticator code are required to sign in. Recovery also requires an email code.</small></div>
                </div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="disable">
                    <h3 class="h6 fw-bold">Disable MFA</h3>
                    <p class="small text-secondary">This also disables self-service password recovery.</p>
                    <div class="row g-3">
                        <div class="col-md-7"><label class="form-label" for="password">Current password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
                        <div class="col-md-5"><label class="form-label" for="authenticator_code">Authenticator code</label><input class="form-control code-input" id="authenticator_code" name="authenticator_code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required></div>
                        <div class="col-12"><button class="btn btn-outline-danger" type="submit">Disable MFA</button></div>
                    </div>
                </form>
            <?php else: ?>
                <ol class="text-secondary ps-3">
                    <li class="mb-2">Open Google Authenticator, Microsoft Authenticator, Authy, or another TOTP app.</li>
                    <li class="mb-2">Add an account manually using the key below. Select <strong>time based</strong>.</li>
                    <li>Enter the six-digit code it generates to confirm setup.</li>
                </ol>
                <div class="mfa-secret my-4" aria-label="Authenticator setup key"><?= e($pendingSecret) ?></div>
                <a class="btn btn-sm btn-outline-secondary mb-4" href="<?= e($authenticatorUri) ?>">Open in authenticator app</a>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="action" value="enable">
                    <div class="row g-3">
                        <div class="col-md-7"><label class="form-label" for="password">Current password</label><input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required></div>
                        <div class="col-md-5"><label class="form-label" for="authenticator_code">Six-digit code</label><input class="form-control code-input" id="authenticator_code" name="authenticator_code" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required></div>
                        <div class="col-12"><button class="btn btn-primary" type="submit">Activate MFA</button></div>
                    </div>
                </form>
            <?php endif; ?>
        </section>
    </div>
    <div class="col-xl-5">
        <aside class="admin-card">
            <h2 class="h5 fw-bold">How recovery works</h2>
            <p class="text-secondary">A password reset requires both:</p>
            <div class="d-grid gap-3">
                <div class="security-status"><i class="bi bi-envelope-check"></i><div><strong class="d-block">Email code</strong><small class="text-secondary">Sent to <?= e($admin['email']) ?></small></div></div>
                <div class="security-status"><i class="bi bi-phone"></i><div><strong class="d-block">Authenticator code</strong><small class="text-secondary">Generated on your enrolled device</small></div></div>
            </div>
        </aside>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
