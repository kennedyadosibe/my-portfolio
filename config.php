<?php
declare(strict_types=1);

function loadLocalEnvironment(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2));
        if (!preg_match('/^[A-Z][A-Z0-9_]*$/', $key)) {
            continue;
        }
        $existingValue = getenv($key);
        if ($existingValue !== false && trim((string) $existingValue) !== '') {
            $_ENV[$key] = (string) $existingValue;
            continue;
        }
        if (strlen($value) >= 2 && (
            ($value[0] === '"' && $value[strlen($value) - 1] === '"')
            || ($value[0] === "'" && $value[strlen($value) - 1] === "'")
        )) {
            $value = substr($value, 1, -1);
        }

        putenv($key . '=' . $value);
        $_ENV[$key] = $value;
    }
}

loadLocalEnvironment(__DIR__ . '/.env');

function environmentValue(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV)) {
        return (string) $_ENV[$key];
    }

    $value = getenv($key);
    return $value === false ? $default : (string) $value;
}

$isProduction = strtolower((string)(environmentValue('PORTFOLIO_ENV', 'local') ?: 'local')) === 'production';

if ($isProduction) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
}

function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function database(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $host = environmentValue('PORTFOLIO_DB_HOST') ?: '127.0.0.1';
    $port = (int)(environmentValue('PORTFOLIO_DB_PORT') ?: 3306);
    $name = environmentValue('PORTFOLIO_DB_NAME') ?: 'ken_portfolio';
    $user = environmentValue('PORTFOLIO_DB_USER') ?: 'root';
    $password = environmentValue('PORTFOLIO_DB_PASSWORD') ?: '';

    $connection = new mysqli($host, $user, $password, $name, $port);
    $connection->set_charset('utf8mb4');

    return $connection;
}

function contactEmail(): string
{
    return environmentValue('PORTFOLIO_CONTACT_EMAIL') ?: 'adosibeken@gmail.com';
}
