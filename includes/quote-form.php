<?php
declare(strict_types=1);
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * Quote form logic: whitelists, tokens, validation, uploads, rate limit and email body.
 * Used by contact.php (to render) and forms/quote.php (to process). See docs/PLAN.md section 4.
 */

const QUOTE_SERVICES = [
    'media-wall'     => 'Media wall',
    'wall-panelling' => 'Wall panelling',
    'flooring'       => 'Flooring',
    'living-room'    => 'Living room interior',
    'commercial'     => 'Commercial / office fit-out',
    'other'          => 'Other / not sure',
];
const QUOTE_TYPES = ['Residential', 'Commercial'];
const QUOTE_MAX_FILES = 3;
const QUOTE_MAX_BYTES = 5 * 1024 * 1024;
const QUOTE_MIN_SECONDS = 4;        // faster than this = bot
const QUOTE_MAX_SECONDS = 7200;     // older than this = expired
const QUOTE_RATE_LIMIT = 5;         // POSTs ...
const QUOTE_RATE_WINDOW = 1800;     // ... per 30 minutes per hashed IP
const QUOTE_MIME_EXT = [
    'image/jpeg'      => 'jpg',
    'image/png'       => 'png',
    'image/webp'      => 'webp',
    'application/pdf' => 'pdf',
];

/** Whitelist a value: $allowed is a list of allowed values, or an array whose KEYS are allowed. Returns '' if not allowed. */
function quote_pick(mixed $value, array $allowed): string
{
    if (!is_string($value)) {
        return '';
    }
    $ok = array_is_list($allowed) ? in_array($value, $allowed, true) : array_key_exists($value, $allowed);
    return $ok ? $value : '';
}

/** CSRF token (per session) and a signed render-time token for the minimum-time check. */
function quote_tokens(): array
{
    if (empty($_SESSION['csrf']) || !is_string($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    $t = (string)time();
    return ['csrf' => $_SESSION['csrf'], 'ts' => $t . '.' . hash_hmac('sha256', $t, $_SESSION['csrf'])];
}

/** 'ok' | 'fast' | 'expired' (expired also covers a tampered token). */
function quote_ts_state(string $ts, string $csrf): string
{
    $parts = explode('.', $ts, 2);
    if (count($parts) !== 2 || !ctype_digit($parts[0])) {
        return 'expired';
    }
    if (!hash_equals(hash_hmac('sha256', $parts[0], $csrf), $parts[1])) {
        return 'expired';
    }
    $age = time() - (int)$parts[0];
    if ($age < QUOTE_MIN_SECONDS) {
        return 'fast';
    }
    return $age > QUOTE_MAX_SECONDS ? 'expired' : 'ok';
}

/** Flash data from a failed no-JS submit (post-redirect-get). Read once. */
function quote_take_flash(): array
{
    $flash = $_SESSION['quote_flash'] ?? null;
    unset($_SESSION['quote_flash']);
    $empty = ['errors' => [], 'old' => [], 'message' => ''];
    return is_array($flash) ? array_merge($empty, $flash) : $empty;
}

/** Normalise one text field. Returns [value, hadInvalidUtf8]. Never returns non-strings. */
function quote_clean(mixed $raw, bool $multiline, int $max): array
{
    if (!is_string($raw)) {
        return ['', false];
    }
    if (!mb_check_encoding($raw, 'UTF-8')) {
        return ['', true];
    }
    $v = trim($raw);
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    if (!$multiline) {
        $v = preg_replace('/[\r\n]+/', ' ', $v) ?? '';
    } else {
        $v = str_replace("\r\n", "\n", $v);
        $v = str_replace("\r", "\n", $v);
    }
    // keep one character more than the limit so over-long input is reported, not silently cut
    return [mb_substr($v, 0, $max + 1), false];
}

/** Validate the POST fields. Returns ['data' => clean values, 'errors' => field => message]. */
function quote_validate(array $post): array
{
    $errors = [];
    $data = [];
    $fields = [
        'name'     => [false, 100],
        'email'    => [false, 254],
        'phone'    => [false, 20],
        'location' => [false, 100],
        'message'  => [true, 5000],
    ];
    foreach ($fields as $key => [$multi, $max]) {
        [$val, $badUtf8] = quote_clean($post[$key] ?? '', $multi, $max);
        $data[$key] = $val;
        if ($badUtf8) {
            $errors[$key] = 'Please remove unusual characters.';
        } elseif (mb_strlen($val) > $max) {
            $errors[$key] = "Please keep this to {$max} characters or fewer.";
        }
    }

    if (!isset($errors['name']) && mb_strlen($data['name']) < 2) {
        $errors['name'] = 'Please enter your name.';
    }
    if (!isset($errors['email']) && ($data['email'] === '' || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false)) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (!isset($errors['phone']) && $data['phone'] !== '') {
        $digits = preg_replace('/\D/', '', $data['phone']) ?? '';
        if (!preg_match('/^[0-9+()\- ]+$/', $data['phone']) || strlen($digits) < 10 || strlen($digits) > 13) {
            $errors['phone'] = 'Please enter a valid UK phone number, or leave it blank.';
        }
    }
    if (!isset($errors['location']) && mb_strlen($data['location']) < 2) {
        $errors['location'] = 'Please enter your postcode or town.';
    }
    if (!isset($errors['message']) && mb_strlen($data['message']) < 10) {
        $errors['message'] = 'Please tell us a little about your project (at least 10 characters).';
    }

    $data['service'] = quote_pick($post['service'] ?? '', QUOTE_SERVICES);
    if ($data['service'] === '') {
        $errors['service'] = 'Please choose a service.';
    }
    $data['property_type'] = quote_pick($post['property_type'] ?? '', QUOTE_TYPES);
    if ($data['property_type'] === '') {
        $errors['property_type'] = 'Please choose residential or commercial.';
    }
    $data['consent'] = ($post['consent'] ?? '') === 'yes' ? 'yes' : '';
    if ($data['consent'] !== 'yes') {
        $errors['consent'] = 'Please confirm you agree to the privacy policy.';
    }

    return ['data' => $data, 'errors' => $errors];
}

/** Check the optional uploads. Returns ['files' => [...], 'error' => ''|message]. Files are only attached to the email. */
function quote_collect_files(array $files): array
{
    $result = ['files' => [], 'error' => ''];
    if (!isset($files['photos']) || !is_array($files['photos'])) {
        return $result;
    }
    $in = $files['photos'];
    $names = is_array($in['name'] ?? null) ? $in['name'] : [$in['name'] ?? ''];
    $count = count($names);
    $items = [];
    for ($i = 0; $i < $count; $i++) {
        $err = is_array($in['error']) ? ($in['error'][$i] ?? UPLOAD_ERR_NO_FILE) : $in['error'];
        if ($err === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $items[] = [
            'error' => (int)$err,
            'tmp'   => is_array($in['tmp_name']) ? (string)($in['tmp_name'][$i] ?? '') : (string)$in['tmp_name'],
            'size'  => is_array($in['size']) ? (int)($in['size'][$i] ?? 0) : (int)$in['size'],
        ];
    }
    if (count($items) > QUOTE_MAX_FILES) {
        $result['error'] = 'Please attach up to 3 files.';
        return $result;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $n = 0;
    foreach ($items as $it) {
        if ($it['error'] === UPLOAD_ERR_INI_SIZE || $it['error'] === UPLOAD_ERR_FORM_SIZE) {
            $result['error'] = 'Each file must be 5 MB or smaller.';
            return $result;
        }
        if ($it['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($it['tmp'])) {
            $result['error'] = 'Sorry, a file could not be uploaded. Please try again.';
            return $result;
        }
        if ($it['size'] > QUOTE_MAX_BYTES) {
            $result['error'] = 'Each file must be 5 MB or smaller.';
            return $result;
        }
        $mime = (string)$finfo->file($it['tmp']);          // never trust the browser's type or the extension
        if (!isset(QUOTE_MIME_EXT[$mime])) {
            $result['error'] = 'Only JPG, PNG, WebP or PDF files can be attached.';
            return $result;
        }
        $n++;
        $result['files'][] = ['tmp' => $it['tmp'], 'mime' => $mime, 'size' => $it['size'], 'name' => 'attachment-' . $n . '.' . QUOTE_MIME_EXT[$mime]];
    }
    return $result;
}

/** Writable folder for runtime data (outbox, rate limit). Falls back to the system temp dir. */
function quote_data_dir(array $config): string
{
    static $dir = null;
    if ($dir !== null) {
        return $dir;
    }
    $configured = (string)($config['data_dir'] ?? '');
    $candidates = [$configured !== '' ? $configured : __DIR__ . '/../data', sys_get_temp_dir() . '/dhomes-data'];
    foreach ($candidates as $d) {
        if (!is_dir($d)) {
            @mkdir($d, 0750, true);
        }
        if (is_dir($d) && is_writable($d)) {
            // second barrier in case the folder is inside the web root
            if (!is_file($d . '/.htaccess')) {
                @file_put_contents($d . '/.htaccess', "Require all denied\n");
            }
            if (!is_file($d . '/index.html')) {
                @file_put_contents($d . '/index.html', '');
            }
            return $dir = $d;
        }
    }
    throw new RuntimeException('No writable data directory for the quote form.');
}

/** Per-IP rate limit (hashed IP, timestamps only). True = allowed. */
function quote_rate_ok(array $config): bool
{
    $dir = quote_data_dir($config) . '/ratelimit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $key = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . ($config['rate_salt'] ?? ''));
    $fh = @fopen($dir . '/' . $key . '.json', 'c+');
    if ($fh === false) {
        return true;                                            // never block real users because of a disk problem
    }
    flock($fh, LOCK_EX);
    $times = json_decode((string)stream_get_contents($fh), true);
    $now = time();
    $times = is_array($times) ? array_values(array_filter($times, fn($t) => is_int($t) && $t > $now - 86400)) : [];
    $recent = count(array_filter($times, fn($t) => $t > $now - QUOTE_RATE_WINDOW));
    $allowed = $recent < QUOTE_RATE_LIMIT;
    if ($allowed) {
        $times[] = $now;
    }
    ftruncate($fh, 0);
    rewind($fh);
    fwrite($fh, json_encode($times));
    flock($fh, LOCK_UN);
    fclose($fh);

    if (random_int(1, 50) === 1) {                              // occasional cleanup of stale files
        foreach (glob($dir . '/*.json') ?: [] as $f) {
            if (filemtime($f) < $now - 86400) {
                @unlink($f);
            }
        }
    }
    return $allowed;
}

/** Plain-text email body (no IP address, no user agent: data minimisation). */
function quote_body(array $d, array $files): string
{
    $row = fn(string $label, string $value): string => str_pad($label, 16) . $value . "\n";
    $attach = 'None';
    if ($files) {
        $parts = array_map(fn($f) => $f['name'] . ' ' . number_format($f['size'] / 1048576, 1) . ' MB', $files);
        $attach = count($files) . ' (' . implode(', ', $parts) . ')';
    }
    $host = (string)parse_url(SITE['base_url'], PHP_URL_HOST);
    return "New quote request from the D-HOMES website\n\n"
        . $row('Name:', $d['name'])
        . $row('Email:', $d['email'])
        . $row('Phone:', $d['phone'] !== '' ? $d['phone'] : 'Not given')
        . $row('Postcode/town:', $d['location'])
        . $row('Service:', QUOTE_SERVICES[$d['service']] ?? $d['service'])
        . $row('Property type:', $d['property_type'])
        . $row('Attachments:', $attach)
        . $row('Consent:', 'Yes, agreed to the privacy policy')
        . "\nMessage:\n" . $d['message'] . "\n\n--\n"
        . 'Sent from the contact form on ' . $host . ' at ' . date('d/m/Y H:i') . " (UK time).\n"
        . "Reply to this email to answer the enquirer directly.\n";
}

/** Parse php.ini sizes like 8M. */
function quote_ini_bytes(string $v): int
{
    $v = trim($v);
    $n = (int)$v;
    return match (strtolower(substr($v, -1))) {
        'g' => $n * 1073741824,
        'm' => $n * 1048576,
        'k' => $n * 1024,
        default => $n,
    };
}
