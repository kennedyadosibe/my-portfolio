<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

startSecureSession();
header('Content-Type: application/json; charset=utf-8');

function respond(bool $success, string $message, int $status = 200): never
{
    http_response_code($status);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Only POST requests are allowed.', 405);
}

$csrfToken = (string)($_POST['csrf_token'] ?? '');
$sessionToken = (string)($_SESSION['csrf_token'] ?? '');

if ($sessionToken === '' || !hash_equals($sessionToken, $csrfToken)) {
    respond(false, 'Your session expired. Refresh the page and try again.', 419);
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || mb_strlen($name) > 100) {
    respond(false, 'Please enter a valid name.', 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
    respond(false, 'Please enter a valid email address.', 422);
}

if ($subject === '' || mb_strlen($subject) > 150) {
    respond(false, 'Please enter a valid subject.', 422);
}

if ($message === '' || mb_strlen($message) > 3000) {
    respond(false, 'Please enter a message of up to 3,000 characters.', 422);
}

try {
    require __DIR__ . '/config.php';
    require __DIR__ . '/mail-service.php';

    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
    $userAgent = mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);

    $statement = database()->prepare(
        'INSERT INTO contact_messages (name, email, subject, message, ip_address, user_agent)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $statement->bind_param('ssssss', $name, $email, $subject, $message, $ipAddress, $userAgent);
    $statement->execute();

    $recipient = contactEmail();
    $emailSetting = database()->prepare(
        'SELECT setting_value FROM site_settings WHERE setting_key = "contact_email" LIMIT 1'
    );
    $emailSetting->execute();
    $savedRecipient = $emailSetting->get_result()->fetch_assoc()['setting_value'] ?? '';
    if (filter_var($savedRecipient, FILTER_VALIDATE_EMAIL)) {
        $recipient = $savedRecipient;
    }
    $mailSubject = 'KentechX portfolio message: ' . $subject;
    $mailBody = implode(PHP_EOL, [
        'A new message was submitted through the KentechX portfolio.',
        '',
        'Name: ' . $name,
        'Email: ' . $email,
        'Subject: ' . $subject,
        '',
        'Message:',
        $message,
        '',
        'Saved in the portfolio contact_messages table.',
    ]);
    $emailSent = sendSiteEmail($recipient, $mailSubject, $mailBody, $email, $name);
    if (!$emailSent) {
        error_log('KentechX email notification could not be sent. The message remains saved in MySQL.');
    }

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    respond(
        true,
        $emailSent
            ? 'Thank you. Your message has been received and sent to Kennedy.'
            : 'Thank you. Your message has been saved for Kennedy.'
    );
} catch (Throwable $exception) {
    error_log('Portfolio contact error: ' . $exception->getMessage());
    respond(false, 'The message could not be saved. Please confirm that MySQL is running and the database has been imported.', 500);
}
