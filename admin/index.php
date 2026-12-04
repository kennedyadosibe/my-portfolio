<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

$stats = [
    'projects' => (int)database()->query('SELECT COUNT(*) AS total FROM projects')->fetch_assoc()['total'],
    'messages' => (int)database()->query('SELECT COUNT(*) AS total FROM contact_messages')->fetch_assoc()['total'],
    'unread' => (int)database()->query('SELECT COUNT(*) AS total FROM contact_messages WHERE is_read = 0')->fetch_assoc()['total'],
    'reports' => (int)database()->query('SELECT COUNT(*) AS total FROM reports WHERE status = "published"')->fetch_assoc()['total'],
];
$recentMessages = database()->query('SELECT id, name, subject, is_read, created_at FROM contact_messages ORDER BY id DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Overview';
require __DIR__ . '/_header.php';
?>
<div class="row g-3 mb-4">
    <?php foreach ([
        ['projects', 'Projects', 'bi-kanban'],
        ['messages', 'All messages', 'bi-inbox'],
        ['unread', 'Unread messages', 'bi-envelope-exclamation'],
        ['reports', 'Published reports', 'bi-file-earmark-check'],
    ] as [$key, $label, $icon]): ?>
        <div class="col-sm-6 col-xl-3"><div class="admin-card metric-card"><i class="bi <?= e($icon) ?>"></i><div><strong><?= $stats[$key] ?></strong><span class="d-block"><?= e($label) ?></span></div></div></div>
    <?php endforeach; ?>
</div>
<div class="admin-card">
    <div class="section-heading"><h2>Recent messages</h2><a class="btn btn-sm btn-outline-primary" href="messages.php">Open inbox</a></div>
    <div class="table-responsive">
        <table class="table"><thead><tr><th>Sender</th><th>Subject</th><th>Status</th><th>Received</th></tr></thead><tbody>
        <?php if (!$recentMessages): ?><tr><td colspan="4" class="text-secondary">No messages yet.</td></tr><?php endif; ?>
        <?php foreach ($recentMessages as $message): ?><tr>
            <td><?= e($message['name']) ?></td><td><?= e($message['subject']) ?></td>
            <td><span class="status-pill <?= $message['is_read'] ? 'status-read' : 'status-unread' ?>"><?= $message['is_read'] ? 'Read' : 'Unread' ?></span></td>
            <td><?= e(date('M j, Y', strtotime($message['created_at']))) ?></td>
        </tr><?php endforeach; ?>
        </tbody></table>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
