<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

$fields = [
    'hero_badge' => ['Hero badge', false],
    'hero_intro' => ['Hero introduction', false],
    'hero_headline_line1' => ['Headline - first line', false],
    'hero_headline_line2' => ['Headline - highlighted line', false],
    'hero_copy' => ['Hero description', true],
    'about_title' => ['About heading', false],
    'about_lead' => ['About introduction', true],
    'about_body_1' => ['About paragraph one', true],
    'about_body_2' => ['About paragraph two', true],
    'journey_title' => ['Journey heading', false],
    'journey_intro' => ['Journey introduction', true],
    'journey_body_1' => ['Journey - BOTECH foundation', true],
    'journey_body_2' => ['Journey - ATU growth', true],
    'journey_body_3' => ['Journey - modern tools and AI', true],
    'journey_body_4' => ['Journey - future vision', true],
    'contact_title' => ['Contact heading', false],
    'contact_copy' => ['Contact description', true],
    'contact_email' => ['Contact email', false],
    'github_url' => ['GitHub URL', false],
    'linkedin_url' => ['LinkedIn URL', false],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim((string)($_POST['contact_email'] ?? ''));
    $githubUrl = trim((string)($_POST['github_url'] ?? ''));
    $linkedinUrl = trim((string)($_POST['linkedin_url'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Enter a valid contact email address.');
        redirect('content.php');
    }
    foreach (['GitHub' => $githubUrl, 'LinkedIn' => $linkedinUrl] as $label => $url) {
        if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
            flash('danger', 'Enter a valid http or https URL for ' . $label . '.');
            redirect('content.php');
        }
    }
    $statement = database()->prepare(
        'INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    foreach ($fields as $key => $_definition) {
        $value = trim((string)($_POST[$key] ?? ''));
        $statement->bind_param('ss', $key, $value);
        $statement->execute();
    }
    flash('success', 'Portfolio content updated.');
    redirect('content.php');
}

$settings = [];
$result = database()->query('SELECT setting_key, setting_value FROM site_settings');
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
$pageTitle = 'Site content';
require __DIR__ . '/_header.php';
?>
<form method="post" class="admin-card">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <div class="section-heading">
        <div><h2>Edit public content</h2><small class="text-secondary">Changes appear on the portfolio after saving.</small></div>
        <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save changes</button>
    </div>
    <div class="editor-grid mt-4">
        <?php foreach ($fields as $key => [$label, $isLong]): ?>
            <div class="<?= $isLong ? 'full' : '' ?>">
                <label class="form-label" for="<?= e($key) ?>"><?= e($label) ?></label>
                <?php if ($isLong): ?>
                    <textarea class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" rows="3"><?= e($settings[$key] ?? '') ?></textarea>
                <?php else: ?>
                    <input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e($settings[$key] ?? '') ?>">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</form>
<?php require __DIR__ . '/_footer.php'; ?>
