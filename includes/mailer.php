<?php
declare(strict_types=1);
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * Sends (or logs) the quote request email with PHPMailer. See docs/PLAN.md section 4.4.
 * Drivers (config.local.php, mail.driver): 'log' writes an .eml file to <data_dir>/outbox (default),
 * 'smtp' sends through SMTP, 'mail' uses PHP mail().
 */

require_once __DIR__ . '/phpmailer/Exception.php';
require_once __DIR__ . '/phpmailer/PHPMailer.php';
require_once __DIR__ . '/phpmailer/SMTP.php';
require_once __DIR__ . '/quote-form.php';

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

function send_quote(array $data, array $files, array $config): bool
{
    $mail = $config['mail'] ?? [];
    $driver = (string)($mail['driver'] ?? 'log');
    $to = trim((string)($mail['to'] ?? ''));
    $from = trim((string)($mail['from'] ?? ''));

    if ($driver !== 'log' && ($to === '' || $from === '')) {
        error_log('D-HOMES quote form: mail.to / mail.from are empty, falling back to the log driver.');
        $driver = 'log';
    }
    if ($driver === 'log') {
        $to = $to !== '' ? $to : 'enquiries@dhomes.invalid';
        $from = $from !== '' ? $from : 'website@dhomes.invalid';
    }

    try {
        $m = new PHPMailer(true);
        $m->CharSet = 'UTF-8';
        $m->isHTML(false);
        $m->setFrom($from, (string)($mail['from_name'] ?? 'D-HOMES website'));
        $m->addAddress($to);
        $m->addReplyTo($data['email'], $data['name']);                  // already validated
        $m->Subject = 'New quote request: ' . (QUOTE_SERVICES[$data['service']] ?? 'Enquiry') . ' (' . $data['property_type'] . ')';
        $m->Body = quote_body($data, $files);
        foreach ($files as $f) {
            $m->addAttachment($f['tmp'], $f['name'], PHPMailer::ENCODING_BASE64, $f['mime']);
        }

        if ($driver === 'smtp') {
            $smtp = $mail['smtp'] ?? [];
            $m->isSMTP();
            $m->Host = (string)($smtp['host'] ?? '');
            $m->Port = (int)($smtp['port'] ?? 587);
            $m->SMTPAuth = true;
            $m->Username = (string)($smtp['user'] ?? '');
            $m->Password = (string)($smtp['pass'] ?? '');
            $m->SMTPSecure = ($smtp['secure'] ?? 'tls') === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $m->SMTPDebug = 0;
            return $m->send();
        }
        if ($driver === 'mail') {
            $m->isMail();
            return $m->send();
        }

        // log driver: build the exact same message, write it to disk instead of sending it
        $m->preSend();
        $dir = quote_data_dir($config) . '/outbox';
        if (!is_dir($dir)) {
            mkdir($dir, 0750, true);
        }
        $file = $dir . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.eml';
        return file_put_contents($file, $m->getSentMIMEMessage()) !== false;
    } catch (MailException | \Throwable $e) {
        error_log('D-HOMES quote form mail error: ' . $e->getMessage());   // never shown to the visitor
        return false;
    }
}
