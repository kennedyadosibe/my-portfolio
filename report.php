<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/site-data.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$report = null;

if ($slug !== '') {
    try {
        $statement = database()->prepare(
            'SELECT title, excerpt, content, image_path, image_alt, published_at
             FROM reports
             WHERE slug = ? AND status = "published"
             LIMIT 1'
        );
        $statement->bind_param('s', $slug);
        $statement->execute();
        $report = $statement->get_result()->fetch_assoc();
    } catch (Throwable $exception) {
        error_log('Report page error: ' . $exception->getMessage());
    }
}

if (!$report) {
    http_response_code(404);
}

$readingMinutes = $report
    ? max(1, (int)ceil(str_word_count(strip_tags((string)$report['content'])) / 200))
    : 0;
$imageDownloadName = '';
if ($report && !empty($report['image_path'])) {
    $imageExtension = strtolower(pathinfo((string)$report['image_path'], PATHINFO_EXTENSION));
    $imageDownloadName = preg_replace('/[^a-z0-9-]+/', '-', $slug) . '-report-image.' . $imageExtension;
}
$canonicalUrl = siteUrl('report.php?slug=' . rawurlencode($slug));
$socialImageUrl = ($report && !empty($report['image_path']))
    ? siteUrl((string)$report['image_path'])
    : '';
$articleStructuredData = $report ? [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $report['title'],
    'description' => $report['excerpt'],
    'datePublished' => date(DATE_ATOM, strtotime((string)$report['published_at'])),
    'dateModified' => date(DATE_ATOM, strtotime((string)$report['published_at'])),
    'mainEntityOfPage' => $canonicalUrl,
    'author' => [
        '@type' => 'Person',
        'name' => 'Kennedy Adosibe Awine',
        'url' => siteUrl(),
    ],
    'publisher' => [
        '@type' => 'Person',
        'name' => 'Kennedy Adosibe Awine',
        'url' => siteUrl(),
    ],
    'image' => $socialImageUrl !== '' ? [$socialImageUrl] : [siteUrl('assets/images/kentechx-profile.jpeg')],
] : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $report ? siteEscape($report['excerpt']) : 'KentechX report not found.' ?>">
    <meta name="robots" content="<?= $report ? 'index, follow, max-image-preview:large' : 'noindex, follow' ?>">
    <title><?= $report ? siteEscape($report['title']) . ' | KentechX' : 'Report not found | KentechX' ?></title>
    <?php if ($report): ?>
        <link rel="canonical" href="<?= siteEscape($canonicalUrl) ?>">
        <meta property="og:type" content="article">
        <meta property="og:title" content="<?= siteEscape($report['title']) ?>">
        <meta property="og:description" content="<?= siteEscape($report['excerpt']) ?>">
        <meta property="og:url" content="<?= siteEscape($canonicalUrl) ?>">
        <meta name="twitter:card" content="<?= $socialImageUrl ? 'summary_large_image' : 'summary' ?>">
        <script type="application/ld+json"><?= json_encode($articleStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
        <?php if ($socialImageUrl): ?>
            <meta property="og:image" content="<?= siteEscape($socialImageUrl) ?>">
            <meta property="og:image:alt" content="<?= siteEscape($report['image_alt'] ?: $report['title']) ?>">
            <meta name="twitter:image" content="<?= siteEscape($socialImageUrl) ?>">
        <?php endif; ?>
    <?php endif; ?>
    <link rel="icon" type="image/jpeg" href="assets/images/kentechx-profile.jpeg">
    <link rel="apple-touch-icon" href="assets/images/kentechx-profile.jpeg">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="report-page">
    <?php if ($report): ?><div class="reading-progress" id="readingProgress" aria-hidden="true"></div><?php endif; ?>
    <nav class="report-nav">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="navbar-brand" href="index.php" aria-label="Return to the KentechX portfolio">
                <img class="brand-avatar" src="assets/images/kentechx-profile.jpeg" alt="" width="42" height="42">
                <span class="brand-word">Ken<span>tech</span>X<small>Field notes</small></span>
            </a>
            <a class="report-back" href="index.php"><i class="bi bi-arrow-left"></i> Visit KentechX</a>
        </div>
    </nav>

    <main>
        <?php if ($report): ?>
            <header class="report-hero">
                <div class="container">
                    <div class="report-hero-inner">
                        <p class="section-tag light">KentechX report</p>
                        <h1><?= siteEscape($report['title']) ?></h1>
                        <p><?= siteEscape($report['excerpt']) ?></p>
                        <div class="report-meta-row">
                            <time datetime="<?= siteEscape((string)$report['published_at']) ?>">
                                Published <?= siteEscape(date('F j, Y', strtotime((string)$report['published_at']))) ?>
                            </time>
                            <span><i class="bi bi-clock"></i> <?= $readingMinutes ?> min read</span>
                        </div>
                    </div>
                </div>
            </header>
            <section class="report-content-wrap <?= !empty($report['image_path']) ? 'has-cover' : '' ?>">
                <div class="container">
                    <?php if (!empty($report['image_path'])): ?>
                        <figure class="report-cover">
                            <button class="report-image-open" id="openReportImage" type="button" aria-label="Open report image at full size">
                                <img src="<?= siteEscape($report['image_path']) ?>" alt="<?= siteEscape($report['image_alt'] ?: $report['title']) ?>">
                                <span><i class="bi bi-arrows-fullscreen"></i> View full image</span>
                            </button>
                            <figcaption>
                                <span><?= siteEscape($report['image_alt'] ?: $report['title']) ?></span>
                                <a href="<?= siteEscape($report['image_path']) ?>" download="<?= siteEscape($imageDownloadName) ?>">
                                    <i class="bi bi-download"></i> Download image
                                </a>
                            </figcaption>
                        </figure>
                    <?php endif; ?>
                    <article class="report-article">
                        <?= nl2br(siteEscape($report['content'])) ?>
                    </article>
                    <aside class="report-engagement">
                        <div>
                            <p>KentechX field notes</p>
                            <h2>Found this useful?</h2>
                            <span>Share the report or explore the systems and ideas behind KentechX.</span>
                        </div>
                        <div class="report-engagement-actions">
                            <button class="btn btn-light btn-lg" id="shareReport" type="button"><i class="bi bi-share me-2"></i> Share report</button>
                            <a class="btn btn-outline-light btn-lg" href="index.php"><i class="bi bi-arrow-left me-2"></i> KentechX portfolio</a>
                        </div>
                    </aside>
                </div>
            </section>
        <?php else: ?>
            <section class="report-not-found">
                <div class="container text-center">
                    <span>404</span>
                    <h1>That report is not published.</h1>
                    <p>It may still be a draft, or the link may have changed.</p>
                    <a class="btn btn-primary btn-lg" href="index.php">Return to KentechX</a>
                </div>
            </section>
        <?php endif; ?>
    </main>
    <?php if ($report && !empty($report['image_path'])): ?>
        <dialog class="report-lightbox" id="reportLightbox">
            <div class="report-lightbox-bar">
                <a href="<?= siteEscape($report['image_path']) ?>" download="<?= siteEscape($imageDownloadName) ?>"><i class="bi bi-download"></i> Download</a>
                <button id="closeReportImage" type="button" aria-label="Close full image"><i class="bi bi-x-lg"></i></button>
            </div>
            <img src="<?= siteEscape($report['image_path']) ?>" alt="<?= siteEscape($report['image_alt'] ?: $report['title']) ?>">
        </dialog>
    <?php endif; ?>
    <?php if ($report): ?>
        <script>
        (() => {
            const progress = document.getElementById('readingProgress');
            const updateProgress = () => {
                const available = document.documentElement.scrollHeight - window.innerHeight;
                const percent = available > 0 ? Math.min(100, Math.max(0, window.scrollY / available * 100)) : 100;
                progress.style.width = `${percent}%`;
            };
            updateProgress();
            window.addEventListener('scroll', updateProgress, { passive: true });
            window.addEventListener('resize', updateProgress);

            const imageDialog = document.getElementById('reportLightbox');
            const openImage = document.getElementById('openReportImage');
            const closeImage = document.getElementById('closeReportImage');
            if (imageDialog && openImage && closeImage) {
                openImage.addEventListener('click', () => imageDialog.showModal());
                closeImage.addEventListener('click', () => imageDialog.close());
                imageDialog.addEventListener('click', (event) => {
                    if (event.target === imageDialog) imageDialog.close();
                });
            }

            const shareButton = document.getElementById('shareReport');
            shareButton.addEventListener('click', async () => {
                const shareData = { title: document.title, text: <?= json_encode((string)$report['excerpt'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>, url: window.location.href };
                try {
                    if (navigator.share) {
                        await navigator.share(shareData);
                    } else {
                        await navigator.clipboard.writeText(window.location.href);
                        const original = shareButton.innerHTML;
                        shareButton.innerHTML = '<i class="bi bi-check2 me-2"></i> Link copied';
                        window.setTimeout(() => { shareButton.innerHTML = original; }, 1800);
                    }
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        window.prompt('Copy this report link:', window.location.href);
                    }
                }
            });
        })();
        </script>
    <?php endif; ?>
</body>
</html>
