<?php
declare(strict_types=1);

header('Content-Type: text/plain; charset=UTF-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/site-data.php';

echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Sitemap: " . siteUrl('sitemap.xml') . "\n";
