<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

$settings = [];
$result = database()->query(
    "SELECT setting_key, setting_value
     FROM site_settings
     WHERE setting_key IN ('cv_path', 'cv_original_name', 'cv_updated_at')"
);
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$currentPath = $settings['cv_path'] ?? 'assets/documents/Kennedy-Adosibe-Awine-CV-Updated.pdf';
$currentName = $settings['cv_original_name'] ?? basename($currentPath);
$updatedAt = $settings['cv_updated_at'] ?? '';
$absoluteCurrentPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $currentPath);
$currentSize = is_file($absoluteCurrentPath) ? filesize($absoluteCurrentPath) : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    try {
        $uploaded = uploadCvPdf($_FILES['cv_file'] ?? []);
        $statement = database()->prepare(
            'INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );

        database()->begin_transaction();
        try {
            $updates = [
                'cv_path' => $uploaded['path'],
                'cv_original_name' => $uploaded['original_name'],
                'cv_updated_at' => date('Y-m-d H:i:s'),
            ];
            foreach ($updates as $key => $value) {
                $statement->bind_param('ss', $key, $value);
                $statement->execute();
            }
            database()->commit();
        } catch (Throwable $exception) {
            database()->rollback();
            deleteUploadedCv($uploaded['path']);
            throw $exception;
        }

        deleteUploadedCv($currentPath);
        flash('success', 'Your new CV is live. Every CV link on the portfolio now uses this PDF.');
    } catch (RuntimeException $exception) {
        flash('danger', $exception->getMessage());
    } catch (Throwable $exception) {
        error_log('CV upload error: ' . $exception->getMessage());
        flash('danger', 'The CV could not be updated. Please try again.');
    }

    redirect('cv.php');
}

$pageTitle = 'CV manager';
require __DIR__ . '/_header.php';
?>
<div class="row g-4">
    <div class="col-xl-7">
        <form method="post" enctype="multipart/form-data" class="admin-card">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <div class="section-heading">
                <div>
                    <h2>Replace public CV</h2>
                    <small class="text-secondary">Upload the latest version once and every CV link will update automatically.</small>
                </div>
            </div>

            <div class="cv-upload-zone mt-4">
                <i class="bi bi-file-earmark-pdf"></i>
                <div>
                    <label class="form-label" for="cv_file">Choose your updated CV</label>
                    <input class="form-control" id="cv_file" name="cv_file" type="file" accept="application/pdf,.pdf" required>
                    <small>PDF only · Maximum file size 10 MB</small>
                </div>
            </div>

            <button class="btn btn-primary mt-4" type="submit">
                <i class="bi bi-cloud-arrow-up me-1"></i> Upload and publish CV
            </button>
        </form>
    </div>

    <div class="col-xl-5">
        <section class="admin-card h-100">
            <div class="current-cv-icon"><i class="bi bi-file-earmark-check"></i></div>
            <p class="text-uppercase text-secondary small fw-bold mt-4 mb-2">Current public CV</p>
            <h2 class="current-cv-name"><?= e($currentName) ?></h2>
            <div class="current-cv-meta">
                <span><i class="bi bi-hdd"></i> <?= $currentSize ? e(number_format($currentSize / 1024, 1)) . ' KB' : 'File unavailable' ?></span>
                <?php if ($updatedAt !== ''): ?>
                    <span><i class="bi bi-clock-history"></i> Updated <?= e(date('M j, Y \a\t g:i A', strtotime($updatedAt))) ?></span>
                <?php endif; ?>
            </div>
            <?php if (is_file($absoluteCurrentPath)): ?>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-outline-primary" href="../<?= e($currentPath) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-eye me-1"></i> Preview
                    </a>
                    <a class="btn btn-outline-dark" href="../<?= e($currentPath) ?>" download>
                        <i class="bi bi-download me-1"></i> Download
                    </a>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
