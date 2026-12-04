<?php
declare(strict_types=1);

function siteEscape(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function siteBaseUrl(): string
{
    $configuredUrl = trim((string)(environmentValue('PORTFOLIO_PUBLIC_URL') ?: ''));
    if ($configuredUrl !== '') {
        return rtrim($configuredUrl, '/');
    }

    $forwardedScheme = strtolower(trim(explode(',', (string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
    $scheme = $forwardedScheme === 'https' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        ? 'https'
        : 'http';
    $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost')) ?: 'localhost';
    $scriptDirectory = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
    $basePath = $scriptDirectory === '/' ? '' : rtrim($scriptDirectory, '/.');

    return $scheme . '://' . $host . $basePath;
}

function siteUrl(string $path = ''): string
{
    return siteBaseUrl() . '/' . ltrim($path, '/');
}

function siteSettings(array $defaults): array
{
    try {
        $result = database()->query('SELECT setting_key, setting_value FROM site_settings');
        while ($row = $result->fetch_assoc()) {
            if (array_key_exists($row['setting_key'], $defaults)) {
                $defaults[$row['setting_key']] = $row['setting_value'];
            }
        }
    } catch (Throwable $exception) {
        error_log('Site settings error: ' . $exception->getMessage());
    }

    return $defaults;
}

function publishedProjects(array $fallback): array
{
    try {
        $result = database()->query(
            'SELECT title, project_type, category, summary, project_role, project_status, project_outcome, project_url, technologies
             FROM projects
             WHERE is_published = 1
             ORDER BY sort_order ASC, id ASC'
        );
        $projects = [];
        while ($row = $result->fetch_assoc()) {
            $technologies = json_decode($row['technologies'], true);
            $projects[] = [
                'title' => $row['title'],
                'type' => $row['project_type'],
                'category' => $row['category'],
                'summary' => $row['summary'],
                'role' => $row['project_role'],
                'status' => $row['project_status'],
                'outcome' => $row['project_outcome'],
                'url' => $row['project_url'],
                'stack' => is_array($technologies) ? $technologies : [],
            ];
        }
        return $projects;
    } catch (Throwable $exception) {
        error_log('Projects error: ' . $exception->getMessage());
        return $fallback;
    }
}

function publishedReports(int $limit = 3): array
{
    try {
        $statement = database()->prepare(
            'SELECT title, slug, excerpt, image_path, image_alt, published_at
             FROM reports
             WHERE status = "published"
             ORDER BY published_at DESC, id DESC
             LIMIT ?'
        );
        $statement->bind_param('i', $limit);
        $statement->execute();
        return $statement->get_result()->fetch_all(MYSQLI_ASSOC);
    } catch (Throwable $exception) {
        error_log('Reports error: ' . $exception->getMessage());
        return [];
    }
}
