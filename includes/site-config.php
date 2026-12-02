<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * Single source of truth for public business details.
 * Fill a value in here and it appears everywhere (header, footer, contact page, privacy policy, JSON-LD).
 * An empty string '' shows a visible "[... TBC]" placeholder on the page.
 * The quote-form recipient is NOT here: it lives in config.local.php (mail.to).
 */

// TBC: set to false at launch (also change robots.txt from "Disallow: /").
const SITE_NOINDEX = true;

const SITE = [
    'business_name'     => 'D-HOMES',
    'legal_name'        => 'D-HOMESUK LTD',
    'phone'             => '',   // TBC: ask client, e.g. '07700 900123'
    'email'             => '',   // TBC: ask client for the public enquiries email
    'address'           => '',   // TBC: trading address ('' = not shown)
    'company_number'    => '',   // TBC: Companies House number (required on the website by UK law)
    'registered_in'     => '',   // TBC: e.g. 'England & Wales'
    'registered_office' => '',   // TBC: registered office address
    'opening_hours'     => '',   // TBC: ask client
    'areas'             => 'England, Scotland & Wales',
    'social'            => [],   // TBC: ['instagram' => 'https://…', 'facebook' => 'https://…']
    'base_url'          => 'https://www.DOMAIN-TBC.co.uk',   // TBC: live domain, no trailing slash
];
