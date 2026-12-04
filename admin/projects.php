<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $action = (string)($_POST['action'] ?? 'save');
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $statement = database()->prepare('DELETE FROM projects WHERE id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        flash('success', 'Project removed.');
        redirect('projects.php');
    }

    if ($action === 'toggle' && $id > 0) {
        $statement = database()->prepare('UPDATE projects SET is_published = 1 - is_published WHERE id = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        flash('success', 'Project visibility updated.');
        redirect('projects.php');
    }

    $title = trim((string)($_POST['title'] ?? ''));
    $slug = makeSlug((string)($_POST['slug'] ?: $title));
    $type = trim((string)($_POST['project_type'] ?? ''));
    $category = trim((string)($_POST['category'] ?? 'web'));
    $summary = trim((string)($_POST['summary'] ?? ''));
    $projectRole = trim((string)($_POST['project_role'] ?? ''));
    $projectStatus = trim((string)($_POST['project_status'] ?? ''));
    $projectOutcome = trim((string)($_POST['project_outcome'] ?? ''));
    $projectUrl = trim((string)($_POST['project_url'] ?? ''));
    $technologies = array_values(array_filter(array_map('trim', explode(',', (string)($_POST['technologies'] ?? '')))));
    $technologyJson = json_encode($technologies, JSON_UNESCAPED_UNICODE);
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $published = isset($_POST['is_published']) ? 1 : 0;

    if ($title === '' || $type === '' || $summary === '') {
        flash('danger', 'Title, project type and executive summary are required.');
        redirect($id ? 'projects.php?edit=' . $id : 'projects.php');
    }
    if ($projectUrl !== '' && (!filter_var($projectUrl, FILTER_VALIDATE_URL) || !in_array(parse_url($projectUrl, PHP_URL_SCHEME), ['http', 'https'], true))) {
        flash('danger', 'Enter a valid http or https project link.');
        redirect($id ? 'projects.php?edit=' . $id : 'projects.php');
    }

    try {
        if ($id > 0) {
            $statement = database()->prepare(
                'UPDATE projects SET title=?, slug=?, project_type=?, category=?, summary=?, project_role=?, project_status=?, project_outcome=?, project_url=?, technologies=?, is_published=?, sort_order=? WHERE id=?'
            );
            $statement->bind_param('ssssssssssiii', $title, $slug, $type, $category, $summary, $projectRole, $projectStatus, $projectOutcome, $projectUrl, $technologyJson, $published, $sortOrder, $id);
        } else {
            $statement = database()->prepare(
                'INSERT INTO projects (title, slug, project_type, category, summary, project_role, project_status, project_outcome, project_url, technologies, is_published, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->bind_param('ssssssssssii', $title, $slug, $type, $category, $summary, $projectRole, $projectStatus, $projectOutcome, $projectUrl, $technologyJson, $published, $sortOrder);
        }
        $statement->execute();
        flash('success', $id ? 'Project updated.' : 'Project created.');
        redirect('projects.php');
    } catch (mysqli_sql_exception $exception) {
        flash('danger', 'Could not save the project. Make sure its slug is unique.');
        redirect($id ? 'projects.php?edit=' . $id : 'projects.php');
    }
}

$editing = null;
if (!empty($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $statement = database()->prepare('SELECT * FROM projects WHERE id = ?');
    $statement->bind_param('i', $id);
    $statement->execute();
    $editing = $statement->get_result()->fetch_assoc();
}
$projects = database()->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC')->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Projects';
require __DIR__ . '/_header.php';
?>
<div class="row g-4">
    <div class="col-xl-5">
        <form method="post" class="admin-card">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="id" value="<?= (int)($editing['id'] ?? 0) ?>">
            <h2 class="h5 fw-bold mb-3"><?= $editing ? 'Edit project' : 'Add project' ?></h2>
            <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" required value="<?= e($editing['title'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Slug</label><input class="form-control" name="slug" value="<?= e($editing['slug'] ?? '') ?>" placeholder="Generated from title"></div>
            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label">Project type</label><input class="form-control" name="project_type" required value="<?= e($editing['project_type'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="form-label">Category</label><input class="form-control" name="category" value="<?= e($editing['category'] ?? 'web') ?>"></div>
            </div>
            <div class="mb-3"><label class="form-label">Executive summary</label><textarea class="form-control" name="summary" rows="5" required><?= e($editing['summary'] ?? '') ?></textarea><small class="d-block mt-2 text-secondary">Focus on the problem, the solution and the value delivered.</small></div>
            <div class="row g-3 mb-3">
                <div class="col-md-7"><label class="form-label">Your role</label><input class="form-control" name="project_role" value="<?= e($editing['project_role'] ?? '') ?>" placeholder="Full-stack developer"></div>
                <div class="col-md-5"><label class="form-label">Project status</label><input class="form-control" name="project_status" value="<?= e($editing['project_status'] ?? '') ?>" placeholder="Developed"></div>
            </div>
            <div class="mb-3"><label class="form-label">Outcome or evidence</label><textarea class="form-control" name="project_outcome" rows="3" placeholder="What changed or became possible?"><?= e($editing['project_outcome'] ?? '') ?></textarea><small class="d-block mt-2 text-secondary">Add a measurable result when you have one; avoid estimates.</small></div>
            <div class="mb-3"><label class="form-label">Live project or repository URL</label><input class="form-control" name="project_url" type="url" value="<?= e($editing['project_url'] ?? '') ?>" placeholder="https://..."></div>
            <?php $editTech = $editing ? implode(', ', json_decode($editing['technologies'], true) ?: []) : ''; ?>
            <div class="mb-3"><label class="form-label">Technologies</label><input class="form-control" name="technologies" value="<?= e($editTech) ?>" placeholder="PHP, MySQL, Bootstrap"></div>
            <div class="row align-items-center g-3 mb-4">
                <div class="col"><label class="form-label">Order</label><input class="form-control" name="sort_order" type="number" value="<?= (int)($editing['sort_order'] ?? count($projects) + 1) ?>"></div>
                <div class="col pt-4"><div class="form-check"><input class="form-check-input" id="published" name="is_published" type="checkbox" <?= !isset($editing['is_published']) || $editing['is_published'] ? 'checked' : '' ?>><label class="form-check-label" for="published">Published</label></div></div>
            </div>
            <button class="btn btn-primary" type="submit"><?= $editing ? 'Save project' : 'Create project' ?></button>
            <?php if ($editing): ?><a class="btn btn-outline-secondary" href="projects.php">Cancel</a><?php endif; ?>
        </form>
    </div>
    <div class="col-xl-7">
        <div class="admin-card">
            <div class="section-heading"><h2>All projects</h2><span class="text-secondary small"><?= count($projects) ?> total</span></div>
            <div class="table-responsive"><table class="table"><thead><tr><th>Project</th><th>Order</th><th>Status</th><th></th></tr></thead><tbody>
            <?php foreach ($projects as $project): ?><tr>
                <td><strong><?= e($project['title']) ?></strong><small class="d-block text-secondary"><?= e($project['project_type']) ?></small></td>
                <td><?= (int)$project['sort_order'] ?></td>
                <td><span class="status-pill <?= $project['is_published'] ? 'status-published' : 'status-draft' ?>"><?= $project['is_published'] ? 'Published' : 'Hidden' ?></span></td>
                <td><div class="d-flex gap-1 justify-content-end">
                    <a class="btn btn-sm btn-outline-primary" href="?edit=<?= (int)$project['id'] ?>">Edit</a>
                    <form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$project['id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-sm btn-outline-secondary" type="submit"><?= $project['is_published'] ? 'Hide' : 'Show' ?></button></form>
                    <form method="post" onsubmit="return confirm('Remove this project?')"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$project['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger" type="submit">Delete</button></form>
                </div></td>
            </tr><?php endforeach; ?>
            </tbody></table></div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
