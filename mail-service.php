<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\Exception as MailerException;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';

function smtpConfigured(): bool
{
    return trim((string)environmentValue('MAIL_HOST')) !== ''
        && trim((string)environmentValue('MAIL_USERNAME')) !== ''
        && trim((string)environmentValue('MAIL_PASSWORD')) !== '';
}

function sendSiteEmail(
    string $recipient,
    string $subject,
    string $body,
    ?string $replyTo = null,
    ?string $replyToName = null
): bool {
    if (!smtpConfigured() || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        error_log('KentechX SMTP is not fully configured.');
        return false;
    }

    $mailer = new PHPMailer(true);
    try {
        $mailer->isSMTP();
        $mailer->Host = trim((string)environmentValue('MAIL_HOST'));
        $mailer->Port = (int)(environmentValue('MAIL_PORT') ?: 587);
        $mailer->SMTPAuth = true;
        $mailer->Username = trim((string)environmentValue('MAIL_USERNAME'));
        $mailer->Password = preg_replace('/\s+/', '', (string)environmentValue('MAIL_PASSWORD')) ?? '';
        $mailer->Timeout = 15;

        $encryption = strtolower(trim((string)(environmentValue('MAIL_ENCRYPTION') ?: 'tls')));
        $mailer->SMTPSecure = $encryption === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;

        $fromAddress = trim((string)(environmentValue('MAIL_FROM_ADDRESS') ?: $mailer->Username));
        $fromName = trim((string)(environmentValue('MAIL_FROM_NAME') ?: 'KentechX'));
        $mailer->setFrom($fromAddress, $fromName);
        $mailer->addAddress($recipient);

        if ($replyTo && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) {
            $mailer->addReplyTo($replyTo, $replyToName ?: $replyTo);
        }

        $mailer->CharSet = PHPMailer::CHARSET_UTF8;
        $mailer->isHTML(false);
        $mailer->Subject = $subject;
        $mailer->Body = $body;
        $mailer->AltBody = $body;
        $mailer->send();

        return true;
    } catch (MailerException $exception) {
        error_log('KentechX SMTP error: ' . $mailer->ErrorInfo);
        return false;
    } catch (Throwable $exception) {
        error_log('KentechX mail error: ' . $exception->getMessage());
        return false;
    }
}
