<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * Template for includes/config.local.php (which is gitignored and holds the real secrets).
 * On each environment: copy this file to config.local.php and fill in the values.
 * Never put real credentials in THIS file.
 */
return [
    'mail' => [
        'driver'    => 'log',      // 'log' (default: write .eml files to data/outbox) | 'smtp' | 'mail' (PHP mail())
        'to'        => '',         // TBC: client's receiving address for quote requests
        'from'      => '',         // TBC: e.g. website@<client-domain>; MUST be on the client's own domain (SPF/DKIM)
        'from_name' => 'D-HOMES website',
        'smtp' => [
            'host'   => '',
            'port'   => 587,
            'secure' => 'tls',     // 'tls' (STARTTLS, port 587) | 'ssl' (port 465)
            'user'   => '',
            'pass'   => '',
        ],
    ],
    'data_dir'  => '',             // '' = <site>/data ; on the real host prefer an absolute path OUTSIDE the web root
    'rate_salt' => 'change-me',    // in config.local.php: any random string of 32+ characters
];
