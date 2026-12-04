<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$flashMessage = pullFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title><?= e($pageTitle) ?> | KentechX Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/admin.css?v=<?= filemtime(__DIR__ . '/assets/admin.css') ?>" rel="stylesheet">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="index.php">
            <img src="../assets/images/kentechx-profile.jpeg" alt="" width="44" height="44">
            <span>KentechX<small>Control room</small></span>
        </a>
        <nav>
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php"><i class="bi bi-grid-1x2"></i> Overview</a>
            <a class="<?= $currentPage === 'content.php' ? 'active' : '' ?>" href="content.php"><i class="bi bi-pencil-square"></i> Site content</a>
            <a class="<?= $currentPage === 'projects.php' ? 'active' : '' ?>" href="projects.php"><i class="bi bi-kanban"></i> Projects</a>
            <a class="<?= $currentPage === 'messages.php' ? 'active' : '' ?>" href="messages.php"><i class="bi bi-inbox"></i> Messages</a>
            <a class="<?= in_array($currentPage, ['reports.php', 'report-edit.php'], true) ? 'active' : '' ?>" href="reports.php"><i class="bi bi-file-earmark-text"></i> Reports</a>
            <a class="<?= $currentPage === 'cv.php' ? 'active' : '' ?>" href="cv.php"><i class="bi bi-file-earmark-person"></i> CV manager</a>
            <a class="<?= $currentPage === 'security.php' ? 'active' : '' ?>" href="security.php"><i class="bi bi-shield-lock"></i> Security</a>
        </nav>
        <div class="sidebar-bottom">
            <a href="../index.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> View portfolio</a>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <button type="submit"><i class="bi bi-box-arrow-left"></i> Sign out</button>
            </form>
        </div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <p>KentechX administration</p>
                <h1><?= e($pageTitle) ?></h1>
            </div>
            <div class="admin-user">
                <span><?= e($_SESSION['admin_name'] ?? 'Administrator') ?></span>
                <small><?= e($_SESSION['admin_email'] ?? '') ?></small>
            </div>
        </header>
        <?php if ($flashMessage): ?>
            <div class="alert alert-<?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div>
        <?php endif; ?>
