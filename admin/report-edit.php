<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$report = null;
if ($id > 0) {
    $statement = database()->prepare('SELECT * FROM reports WHERE id = ?');
    $statement->bind_param('i', $id);
    $statement->execute();
    $report = $statement->get_result()->fetch_assoc();
    if (!$report) {
        http_response_code(404);
        exit('Report not found');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $title = trim((string)($_POST['title'] ?? ''));
    $slug = makeSlug((string)($_POST['slug'] ?: $title));
    $excerpt = trim((string)($_POST['excerpt'] ?? ''));
    $content = trim((string)($_POST['content'] ?? ''));
    $imageAlt = trim((string)($_POST['image_alt'] ?? ''));
    $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    if ($title === '' || $excerpt === '' || $content === '') {
        flash('danger', 'Title, excerpt and report content are required.');
        redirect($id ? 'report-edit.php?id=' . $id : 'report-edit.php');
    }
    $oldImagePath = $report['image_path'] ?? null;
    $imagePath = $oldImagePath;
    $newImagePath = null;
    try {
        $newImagePath = uploadReportImage($_FILES['report_image'] ?? []);
        if ($newImagePath !== null) {
            $imagePath = $newImagePath;
        } elseif (isset($_POST['remove_image'])) {
            $imagePath = null;
            $imageAlt = '';
        }
        if ($imagePath && $imageAlt === '') {
            $imageAlt = $title;
        }

        if ($id > 0) {
            $statement = database()->prepare(
                'UPDATE reports SET title=?, slug=?, excerpt=?, content=?, image_path=?, image_alt=?, status=?,
                 published_at=IF(?="published", COALESCE(published_at, NOW()), NULL) WHERE id=?'
            );
            $statement->bind_param('ssssssssi', $title, $slug, $excerpt, $content, $imagePath, $imageAlt, $status, $status, $id);
        } else {
            $statement = database()->prepare(
                'INSERT INTO reports (title, slug, excerpt, content, image_path, image_alt, status, published_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, IF(?="published", NOW(), NULL))'
            );
            $statement->bind_param('ssssssss', $title, $slug, $excerpt, $content, $imagePath, $imageAlt, $status, $status);
        }
        $statement->execute();
        if ($oldImagePath && $oldImagePath !== $imagePath) {
            deleteReportImage($oldImagePath);
        }
        flash('success', $status === 'published' ? 'Report saved and published.' : 'Draft saved.');
        redirect('reports.php');
    } catch (Throwable $exception) {
        if ($newImagePath) {
            deleteReportImage($newImagePath);
        }
        $message = $exception instanceof RuntimeException
            ? $exception->getMessage()
            : 'Could not save the report. Make sure its slug is unique.';
        flash('danger', $message);
        redirect($id ? 'report-edit.php?id=' . $id : 'report-edit.php');
    }
}

$pageTitle = $report ? 'Edit report' : 'New report';
require __DIR__ . '/_header.php';
?>
<form method="post" enctype="multipart/form-data" class="admin-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= (int)($report['id'] ?? 0) ?>">
    <div class="section-heading"><h2><?= e($pageTitle) ?></h2><a class="btn btn-outline-secondary" href="reports.php">Back to reports</a></div>
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Title</label><input class="form-control" name="title" required value="<?= e($report['title'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="draft" <?= ($report['status'] ?? '') !== 'published' ? 'selected' : '' ?>>Draft</option><option value="published" <?= ($report['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option></select></div>
        <div class="col-12"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($report['slug'] ?? '') ?>" placeholder="Generated from title"></div>
        <div class="col-12"><label class="form-label">Short summary</label><textarea class="form-control" name="excerpt" rows="3" required><?= e($report['excerpt'] ?? '') ?></textarea></div>
        <div class="col-md-7">
            <label class="form-label" for="report_image">Report image</label>
            <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
            <input class="form-control" id="report_image" name="report_image" type="file" accept="image/jpeg,image/png,image/webp">
            <small class="d-block mt-2 text-secondary">JPEG, PNG or WebP. Maximum 5 MB. Landscape images work best.</small>
        </div>
        <div class="col-md-5">
            <label class="form-label" for="image_alt">Image description</label>
            <input class="form-control" id="image_alt" name="image_alt" maxlength="255" value="<?= e($report['image_alt'] ?? '') ?>" placeholder="Describe the image">
            <small class="d-block mt-2 text-secondary">Used for accessibility and search engines.</small>
        </div>
        <?php if (!empty($report['image_path'])): ?>
            <div class="col-12">
                <div class="report-image-preview">
                    <img src="../<?= e($report['image_path']) ?>" alt="<?= e($report['image_alt'] ?: $report['title']) ?>">
                    <div>
                        <strong>Current report image</strong>
                        <div class="form-check mt-2"><input class="form-check-input" id="remove_image" name="remove_image" type="checkbox"><label class="form-check-label" for="remove_image">Remove this image</label></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="col-12"><label class="form-label">Report content</label><textarea class="form-control" name="content" rows="16" required placeholder="Write the report here. Paragraph breaks will be preserved."><?= e($report['content'] ?? '') ?></textarea></div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Save report</button></div>
    </div>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
