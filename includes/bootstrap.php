<?php
declare(strict_types=1);
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * Loaded first by every page. Defines config + helpers. Produces no output.
 * PHP 8.1 compatible. Every dynamic value printed into HTML must go through e().
 */

date_default_timezone_set('Europe/London');
mb_internal_encoding('UTF-8');

require __DIR__ . '/site-config.php';

// Secrets / mail settings: config.local.php on the server, the sample file otherwise (log driver).
$CONFIG = require is_file(__DIR__ . '/config.local.php') ? __DIR__ . '/config.local.php' : __DIR__ . '/config.sample.php';

const PH_LABELS = [
    'phone'            => 'Phone',
    'email'            => 'Email',
    'address'          => 'Address',
    'company_number'   => 'Company number',
    'registered_in'    => 'Place of registration',
    'registered_office' => 'Registered office',
    'opening_hours'    => 'Opening hours',
];

/** Escape for HTML text and attributes. */
function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** A business detail from SITE, or a visible [Label TBC] placeholder while it is empty. */
function ph(string $key): string
{
    $value = trim((string)(SITE[$key] ?? ''));
    if ($value !== '') {
        return e($value);
    }
    return '<span data-placeholder="' . e($key) . '">[' . e(PH_LABELS[$key] ?? $key) . ' TBC]</span>';
}

/** tel: digits. Strips everything except digits and +, and turns a leading 0 into +44. */
function tel_href(string $phone): string
{
    $digits = preg_replace('/[^0-9+]/', '', $phone) ?? '';
    if (str_starts_with($digits, '0')) {
        $digits = '+44' . substr($digits, 1);
    }
    return $digits;
}

/**
 * Phone / email link. Real link when filled; placeholder anchor (no href) when empty.
 * $prefixHtml is trusted developer markup only (an icon or "Call ").
 */
function contact_link(string $key, string $class = '', string $prefixHtml = ''): string
{
    $value = trim((string)(SITE[$key] ?? ''));
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $prefix = $prefixHtml !== '' ? $prefixHtml . ' ' : '';
    if ($value === '') {
        return '<a' . $cls . ' data-placeholder="' . e($key) . '">' . $prefix . '[' . e(PH_LABELS[$key] ?? $key) . ' TBC]</a>';
    }
    $href = $key === 'phone' ? 'tel:' . tel_href($value) : 'mailto:' . $value;
    return '<a href="' . e($href) . '"' . $cls . '>' . $prefix . e($value) . '</a>';
}

/** Absolute URL on the live domain (canonical, OG, JSON-LD). */
function url(string $path = ''): string
{
    return rtrim(SITE['base_url'], '/') . '/' . ltrim($path, '/');
}

/** Cache-busting URL for local assets (CSS/JS): appends ?v=filemtime. */
function asset(string $path): string
{
    $file = __DIR__ . '/../' . $path;
    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

/** ' class="active" aria-current="page"' for the nav item whose slug matches the page. */
function nav_attrs(string $slug, array $page): string
{
    return ($page['slug'] ?? '') === $slug ? ' class="active" aria-current="page"' : '';
}

function is_https(): bool
{
    // Deliberately ignores X-Forwarded-Proto. If the host sits behind a proxy, revisit (Phase 2).
    $https = $_SERVER['HTTPS'] ?? '';
    return ($https !== '' && strtolower($https) !== 'off') || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

/** Sessions are only started on contact.php and forms/quote.php, so other pages set no cookie. */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_start([
        'cookie_httponly'  => true,
        'cookie_samesite'  => 'Lax',
        'cookie_secure'    => is_https(),
        'use_strict_mode'  => true,
        'use_only_cookies' => true,
    ]);
}

/** <script type="application/ld+json"> block. JSON_HEX_TAG stops a "</script>" breakout. */
function json_ld(array $data): string
{
    return '<script type="application/ld+json">'
        . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP)
        . '</script>';
}
