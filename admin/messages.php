<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = (string)($_POST['action'] ?? '');
    if ($id > 0 && in_array($action, ['read', 'unread'], true)) {
        $isRead = $action === 'read' ? 1 : 0;
        $statement = database()->prepare('UPDATE contact_messages SET is_read = ? WHERE id = ?');
        $statement->bind_param('ii', $isRead, $id);
        $statement->execute();
        flash('success', $isRead ? 'Message marked as read.' : 'Message marked as unread.');
    }
    redirect('messages.php');
}

$messages = database()->query(
    'SELECT id, name, email, subject, message, is_read, created_at
     FROM contact_messages ORDER BY id DESC'
)->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Messages';
require __DIR__ . '/_header.php';
?>
<div class="admin-card">
    <div class="section-heading"><div><h2>Portfolio inbox</h2><small class="text-secondary"><?= count($messages) ?> message(s)</small></div></div>
    <?php if (!$messages): ?><p class="text-secondary mb-0">No messages have been received yet.</p><?php endif; ?>
    <div class="d-grid gap-3">
        <?php foreach ($messages as $message): ?>
            <article class="border rounded-4 p-3 <?= $message['is_read'] ? 'bg-light' : 'bg-white shadow-sm' ?>">
                <div class="d-flex flex-wrap justify-content-between gap-3 mb-2">
                    <div>
                        <strong><?= e($message['name']) ?></strong>
                        <a class="d-block small" href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a>
                    </div>
                    <div class="text-end">
                        <span class="status-pill <?= $message['is_read'] ? 'status-read' : 'status-unread' ?>"><?= $message['is_read'] ? 'Read' : 'Unread' ?></span>
                        <small class="d-block text-secondary mt-1"><?= e(date('M j, Y g:i a', strtotime($message['created_at']))) ?></small>
                    </div>
                </div>
                <h3 class="h6"><?= e($message['subject']) ?></h3>
                <div class="message-body mb-3"><?= e($message['message']) ?></div>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= (int)$message['id'] ?>">
                    <input type="hidden" name="action" value="<?= $message['is_read'] ? 'unread' : 'read' ?>">
                    <button class="btn btn-sm btn-outline-secondary" type="submit"><?= $message['is_read'] ? 'Mark unread' : 'Mark read' ?></button>
                </form>
            </article>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
