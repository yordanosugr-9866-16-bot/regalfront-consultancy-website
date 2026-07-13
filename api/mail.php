<?php
/**
 * api/mail.php — sends an email notification when a new inquiry comes in,
 * using the REGALFRONT email account's own SMTP server (the one from the
 * Ethio Telecom email setup — admin@regalefrontconsultancyplc.et).
 *
 * Email failures never block a submission from being saved — see how
 * this is called in submit.php (wrapped in try/catch, errors only logged).
 */

require_once __DIR__ . '/lib/PHPMailer/Exception.php';
require_once __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/lib/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * @throws PHPMailerException on failure — caller should catch this.
 */
function send_inquiry_notification(array $submission): void {
    if (!defined('SMTP_HOST') || SMTP_HOST === '') {
        // Email notifications not configured — silently skip.
        return;
    }

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->Port = defined('SMTP_PORT') ? SMTP_PORT : 587;
    $mail->SMTPSecure = defined('SMTP_SECURE') ? SMTP_SECURE : 'tls';
    $mail->Timeout = 8;       // seconds — fail fast instead of hanging the request
    $mail->SMTPKeepAlive = false;

    $mail->setFrom(SMTP_USER, 'REGALFRONT Website');
    $mail->addAddress(defined('NOTIFY_EMAIL') ? NOTIFY_EMAIL : SMTP_USER);
    $mail->addReplyTo($submission['email'], $submission['name']);

    $mail->Subject = 'New inquiry: ' . $submission['name']
        . (!empty($submission['organization']) ? ' — ' . $submission['organization'] : '');

    $mail->Body =
        "New inquiry received on the REGALFRONT website:\n\n" .
        "Name: {$submission['name']}\n" .
        "Organization: " . ($submission['organization'] ?: '-') . "\n" .
        "Email: {$submission['email']}\n" .
        "Phone: " . ($submission['phone'] ?: '-') . "\n" .
        "Subject: {$submission['subject']}\n" .
        "Message: " . ($submission['message'] ?: '-') . "\n";

    $mail->send();
}
