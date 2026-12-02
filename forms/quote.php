<?php
declare(strict_types=1);

/**
 * Quote form endpoint (POST only). Works with and without JavaScript:
 *  - JS sends Accept: application/json and gets {ok, message, errors}
 *  - no JS gets a 303 redirect back to contact.php (flash data on failure)
 * See docs/PLAN.md section 4.
 */

require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/quote-form.php';
require __DIR__ . '/../includes/mailer.php';

start_secure_session();
header('Cache-Control: no-store');
$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

/** Send the response and stop. */
function quote_respond(bool $json, int $status, bool $ok, string $message, array $errors = [], array $old = []): never
{
    if ($json) {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => (object)$errors], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($ok) {
        header('Location: ../contact.php?sent=1#quote-form', true, 303);
        exit;
    }
    $_SESSION['quote_flash'] = ['errors' => $errors, 'old' => $old, 'message' => $message];
    header('Location: ../contact.php#quote-form', true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    if ($wantsJson) {
        header('Allow: POST');
        quote_respond(true, 405, false, 'Method not allowed.');
    }
    header('Location: ../contact.php', true, 303);
    exit;
}

// PHP empties $_POST when the body is bigger than post_max_size, so this must come before the CSRF check
if ($_POST === [] && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > quote_ini_bytes((string)ini_get('post_max_size'))) {
    $msg = 'Your files are too large. Please attach up to 3 files of max 5 MB each.';
    quote_respond($wantsJson, 422, false, $msg, ['photos' => $msg]);
}

// CSRF
if (!hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($_POST['csrf'] ?? '')) || empty($_SESSION['csrf'])) {
    quote_respond($wantsJson, 403, false, 'Your session has expired. Please reload the page and try again.');
}

// Rate limit
if (!quote_rate_ok($CONFIG)) {
    quote_respond($wantsJson, 429, false, 'Too many requests. Please wait a few minutes or contact us by phone or email.');
}

// Honeypot: look like a success, send nothing
if (trim((string)($_POST['website'] ?? '')) !== '') {
    quote_respond($wantsJson, 200, true, 'Thank you, your quote request has been sent. We\'ll be in touch soon.');
}

// Minimum-time token
$state = quote_ts_state((string)($_POST['ts'] ?? ''), (string)$_SESSION['csrf']);
if ($state === 'fast') {
    quote_respond($wantsJson, 200, true, 'Thank you, your quote request has been sent. We\'ll be in touch soon.');
}
$old = [];
if ($state === 'expired') {
    foreach (['name', 'email', 'phone', 'location', 'service', 'property_type', 'message'] as $k) {
        $old[$k] = is_string($_POST[$k] ?? null) ? mb_substr((string)$_POST[$k], 0, 5000) : '';
    }
    quote_respond($wantsJson, 422, false, 'This form has expired. Please submit it again.', [], $old);
}

// Validate
$checked = quote_validate($_POST);
$data = $checked['data'];
$errors = $checked['errors'];
$upload = quote_collect_files($_FILES);
if ($upload['error'] !== '') {
    $errors['photos'] = $upload['error'];
}
if ($errors) {
    $old = $data;
    unset($old['consent']);
    if (!$wantsJson && $upload['files'] && !isset($errors['photos'])) {
        $errors['photos'] = 'Please re-attach your files.';   // files cannot be re-filled after a redirect
    }
    quote_respond($wantsJson, 422, false, 'Please check the highlighted fields.', $errors, $old);
}

// Send
if (!send_quote($data, $upload['files'], $CONFIG)) {
    quote_respond($wantsJson, 500, false, 'Sorry, something went wrong. Please try again or contact us directly.', [], $data);
}
quote_respond($wantsJson, 200, true, 'Thank you, your quote request has been sent. We\'ll be in touch soon.');
