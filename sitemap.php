<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=UTF-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/site-data.php';

$urls = [
    ['location' => siteUrl(), 'last_modified' => date('Y-m-d', filemtime(__DIR__ . '/index.php'))],
];

try {
    $result = database()->query(
        'SELECT slug, COALESCE(updated_at, published_at) AS last_modified
         FROM reports
         WHERE status = "published"
         ORDER BY published_at DESC, id DESC'
    );
    while ($report = $result->fetch_assoc()) {
        $urls[] = [
            'location' => siteUrl('report.php?slug=' . rawurlencode((string)$report['slug'])),
            'last_modified' => date('Y-m-d', strtotime((string)$report['last_modified'])),
        ];
    }
} catch (Throwable $exception) {
    error_log('Sitemap error: ' . $exception->getMessage());
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $url) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($url['location'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . htmlspecialchars($url['last_modified'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
