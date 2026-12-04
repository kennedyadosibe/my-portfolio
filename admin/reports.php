<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = (string)($_POST['action'] ?? '');
    if ($id > 0 && $action === 'delete') {
        $imageStatement = database()->prepare('SELECT image_path FROM reports WHERE id = ? LIMIT 1');
        $imageStatement->bind_param('i', $id);
        $imageStatement->execute();
        $imagePath = $imageStatement->get_result()->fetch_assoc()['image_path'] ?? null;
        $statement = database()->prepare('DELETE FROM reports WHERE id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        deleteReportImage($imagePath);
        flash('success', 'Report deleted.');
    } elseif ($id > 0 && $action === 'toggle') {
        $statement = database()->prepare(
            'UPDATE reports
             SET published_at = IF(status = "published", NULL, COALESCE(published_at, NOW())),
                 status = IF(status = "published", "draft", "published")
             WHERE id = ?'
        );
        $statement->bind_param('i', $id);
        $statement->execute();
        flash('success', 'Report publication status updated.');
    }
    redirect('reports.php');
}

$reports = database()->query('SELECT * FROM reports ORDER BY updated_at DESC')->fetch_all(MYSQLI_ASSOC);
$currentHost = strtolower(explode(':', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'))[0]);
$isLocalHost = in_array($currentHost, ['localhost', '127.0.0.1', '::1'], true);
$pageTitle = 'Reports';
require __DIR__ . '/_header.php';
?>
<div class="admin-card">
    <div class="section-heading">
        <div><h2>Reports and articles</h2><small class="text-secondary">Write privately, then publish when ready.</small></div>
        <a class="btn btn-primary" href="report-edit.php"><i class="bi bi-plus-lg me-1"></i> New report</a>
    </div>
    <?php if ($isLocalHost): ?>
        <div class="alert alert-warning small">
            <strong>Local preview:</strong> copied links currently work only on this computer. The same buttons will copy public links after the portfolio is hosted on a public domain.
        </div>
    <?php endif; ?>
    <div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Status</th><th>Updated</th><th></th></tr></thead><tbody>
        <?php if (!$reports): ?><tr><td colspan="4" class="text-secondary">No reports yet.</td></tr><?php endif; ?>
        <?php foreach ($reports as $report): ?><tr>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($report['image_path']): ?><img class="report-list-thumb" src="../<?= e($report['image_path']) ?>" alt=""><?php endif; ?>
                    <div><strong><?= e($report['title']) ?></strong><small class="d-block text-secondary"><?= e($report['slug']) ?></small></div>
                </div>
            </td>
            <td><span class="status-pill <?= $report['status'] === 'published' ? 'status-published' : 'status-draft' ?>"><?= e(ucfirst($report['status'])) ?></span></td>
            <td><?= e(date('M j, Y', strtotime($report['updated_at']))) ?></td>
            <td><div class="d-flex gap-1 justify-content-end">
                <?php if ($report['status'] === 'published'): ?>
                    <a class="btn btn-sm btn-outline-success" href="../report.php?slug=<?= rawurlencode((string)$report['slug']) ?>" target="_blank" rel="noopener noreferrer">View live</a>
                    <button
                        class="btn btn-sm btn-outline-dark copy-report-link"
                        type="button"
                        data-report-path="../report.php?slug=<?= e(rawurlencode((string)$report['slug'])) ?>"
                    >Copy link</button>
                <?php endif; ?>
                <a class="btn btn-sm btn-outline-primary" href="report-edit.php?id=<?= (int)$report['id'] ?>">Edit</a>
                <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$report['id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-sm btn-outline-secondary" type="submit"><?= $report['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button></form>
                <form method="post" onsubmit="return confirm('Delete this report?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$report['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger" type="submit">Delete</button></form>
            </div></td>
        </tr><?php endforeach; ?>
    </tbody></table></div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
