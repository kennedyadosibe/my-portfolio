<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';

startSecureSession();
header('Content-Type: text/html; charset=UTF-8');

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf'];
}

function verifyCsrf(): void
{
    $submitted = (string)($_POST['csrf_token'] ?? '');
    if ($submitted === '' || !hash_equals(csrfToken(), $submitted)) {
        http_response_code(419);
        exit('Your session expired. Return to the previous page and try again.');
    }
}

function adminCount(): int
{
    return (int)database()->query('SELECT COUNT(*) AS total FROM admins')->fetch_assoc()['total'];
}

function isAdmin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        header('Location: login.php');
        exit;
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function pullFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function makeSlug(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-') ?: 'item-' . bin2hex(random_bytes(3));
}

function generateMfaSecret(int $bytes = 20): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $binary = '';
    foreach (str_split(random_bytes($bytes)) as $character) {
        $binary .= str_pad(decbin(ord($character)), 8, '0', STR_PAD_LEFT);
    }
    $secret = '';
    foreach (str_split($binary, 5) as $chunk) {
        $secret .= $alphabet[bindec(str_pad($chunk, 5, '0', STR_PAD_RIGHT))];
    }
    return $secret;
}

function decodeBase32(string $secret): string
{
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $secret = strtoupper(preg_replace('/[^A-Z2-7]/', '', $secret) ?? '');
    $binary = '';
    foreach (str_split($secret) as $character) {
        $position = strpos($alphabet, $character);
        if ($position === false) {
            return '';
        }
        $binary .= str_pad(decbin($position), 5, '0', STR_PAD_LEFT);
    }
    $decoded = '';
    foreach (str_split($binary, 8) as $chunk) {
        if (strlen($chunk) === 8) {
            $decoded .= chr(bindec($chunk));
        }
    }
    return $decoded;
}

function currentTotp(string $secret, ?int $timeSlice = null): string
{
    $timeSlice ??= (int)floor(time() / 30);
    $key = decodeBase32($secret);
    $counter = pack('N2', 0, $timeSlice);
    $hash = hash_hmac('sha1', $counter, $key, true);
    $offset = ord($hash[19]) & 0x0f;
    $number = (
        ((ord($hash[$offset]) & 0x7f) << 24) |
        ((ord($hash[$offset + 1]) & 0xff) << 16) |
        ((ord($hash[$offset + 2]) & 0xff) << 8) |
        (ord($hash[$offset + 3]) & 0xff)
    ) % 1000000;
    return str_pad((string)$number, 6, '0', STR_PAD_LEFT);
}

function verifyTotp(string $secret, string $code): bool
{
    $code = preg_replace('/\D/', '', $code) ?? '';
    if (strlen($code) !== 6 || $secret === '') {
        return false;
    }
    $timeSlice = (int)floor(time() / 30);
    for ($window = -1; $window <= 1; $window++) {
        if (hash_equals(currentTotp($secret, $timeSlice + $window), $code)) {
            return true;
        }
    }
    return false;
}

function uploadReportImage(array $file): ?string
{
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($error !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The image upload did not complete. Please try again.');
    }
    if ((int)($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('The report image must be 5 MB or smaller.');
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($extensions[$mimeType])) {
        throw new RuntimeException('Upload a JPEG, PNG, or WebP image.');
    }
    $dimensions = getimagesize($file['tmp_name']);
    if (!$dimensions || $dimensions[0] < 200 || $dimensions[1] < 200 || $dimensions[0] > 6000 || $dimensions[1] > 6000) {
        throw new RuntimeException('Use an image between 200×200 and 6000×6000 pixels.');
    }

    $uploadDirectory = dirname(__DIR__) . '/assets/uploads/reports';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        throw new RuntimeException('The report image folder could not be created.');
    }
    $filename = bin2hex(random_bytes(20)) . '.' . $extensions[$mimeType];
    $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('The report image could not be saved.');
    }
    return 'assets/uploads/reports/' . $filename;
}

function deleteReportImage(?string $imagePath): void
{
    $prefix = 'assets/uploads/reports/';
    if (!$imagePath || !str_starts_with($imagePath, $prefix)) {
        return;
    }
    $filename = basename($imagePath);
    if (!preg_match('/^[a-f0-9]{40}\.(jpg|png|webp)$/', $filename)) {
        return;
    }
    $absolutePath = dirname(__DIR__) . '/assets/uploads/reports/' . $filename;
    if (is_file($absolutePath)) {
        unlink($absolutePath);
    }
}

function uploadCvPdf(array $file): array
{
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_NO_FILE) {
        throw new RuntimeException('Choose a PDF file to upload.');
    }
    if ($error !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('The CV upload did not complete. Please try again.');
    }
    if ((int)($file['size'] ?? 0) > 10 * 1024 * 1024) {
        throw new RuntimeException('The CV must be 10 MB or smaller.');
    }

    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $signature = file_get_contents($file['tmp_name'], false, null, 0, 5);
    if ($mimeType !== 'application/pdf' || $signature !== '%PDF-') {
        throw new RuntimeException('Upload a valid PDF document.');
    }

    $uploadDirectory = dirname(__DIR__) . '/assets/uploads/cv';
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        throw new RuntimeException('The CV upload folder could not be created.');
    }

    $filename = 'kennedy-awine-cv-' . bin2hex(random_bytes(12)) . '.pdf';
    $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('The CV could not be saved.');
    }

    $originalName = basename((string)($file['name'] ?? 'Kennedy-Adosibe-Awine-CV.pdf'));
    if (!str_ends_with(strtolower($originalName), '.pdf')) {
        $originalName .= '.pdf';
    }

    return [
        'path' => 'assets/uploads/cv/' . $filename,
        'original_name' => mb_substr($originalName, 0, 190),
    ];
}

function deleteUploadedCv(?string $cvPath): void
{
    $prefix = 'assets/uploads/cv/';
    if (!$cvPath || !str_starts_with($cvPath, $prefix)) {
        return;
    }

    $filename = basename($cvPath);
    if (!preg_match('/^kennedy-awine-cv-[a-f0-9]{24}\.pdf$/', $filename)) {
        return;
    }

    $absolutePath = dirname(__DIR__) . '/assets/uploads/cv/' . $filename;
    if (is_file($absolutePath)) {
        unlink($absolutePath);
    }
}
