<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * Site header: sends headers, then emits <head>, skip link, top bar and navigation.
 * Expects $page (see the page shape in docs/PLAN.md section 1.3) set by the including page.
 */

$page += [
    'slug'           => '',
    'title'          => SITE['business_name'],
    'description'    => '',
    'canonical_path' => '',
    'body_class'     => '',
    'preload_hero'   => false,
    'noindex'        => false,
    'root_relative'  => false,
];
$base = $page['root_relative'] ? '/' : '';   // 404.php is served for missing URLs at any depth, so it uses root-relative URLs
$noindex = SITE_NOINDEX || $page['noindex'];
if ($noindex) {
    header('X-Robots-Tag: noindex, nofollow');
}

$nav = [
    ['slug' => 'index', 'href' => 'index.php', 'label' => 'Home'],
    ['slug' => 'services', 'href' => 'services.php', 'label' => 'Our Services', 'children' => [
        ['services.php#media-walls', 'Media Walls'],
        ['services.php#wall-panelling', 'Wall Panelling'],
        ['services.php#flooring', 'Flooring'],
        ['services.php#living-rooms', 'Living Room Interiors'],
        ['services.php#commercial-fit-outs', 'Commercial Fit-Outs'],
    ]],
    ['slug' => 'commercial', 'href' => 'commercial-interiors.php', 'label' => 'Commercial Interiors'],
    ['slug' => 'projects', 'href' => 'projects.php', 'label' => 'Our Projects'],
    ['slug' => 'testimonials', 'href' => 'index.php#testimonials', 'label' => 'Testimonials'],   // section on the home page
    ['slug' => 'contact', 'href' => 'contact.php', 'label' => 'Contact'],
];
?>
<!DOCTYPE html>
<html lang="en-GB">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= e($page['title']) ?></title>
  <meta name="description" content="<?= e($page['description']) ?>">
<?php if ($noindex): ?>
  <meta name="robots" content="noindex, nofollow"><!-- TBC: remove at launch (set SITE_NOINDEX to false in includes/site-config.php) -->
<?php endif; ?>
<?php if ($page['slug'] !== '404'): ?>
  <link rel="canonical" href="<?= e(url($page['canonical_path'])) ?>">
<?php endif; ?>

  <!-- Open Graph / Twitter -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(SITE['business_name']) ?>">
  <meta property="og:title" content="<?= e($page['title']) ?>">
  <meta property="og:description" content="<?= e($page['description']) ?>">
  <meta property="og:url" content="<?= e(url($page['canonical_path'])) ?>">
  <meta property="og:image" content="<?= e(url('assets/img/og/og-default.jpg')) ?>">
  <meta property="og:locale" content="en_GB">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Favicons -->
  <link href="<?= $base ?>assets/img/brand/favicon.svg" rel="icon" type="image/svg+xml">
  <link href="<?= $base ?>assets/img/brand/favicon-32.png" rel="icon" sizes="32x32">
  <link href="<?= $base ?>assets/img/brand/apple-touch-icon.png" rel="apple-touch-icon">
  <meta name="theme-color" content="#0c0b09">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,400&family=Poppins:wght@400;500;600&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= $base ?>assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base ?>assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= $base ?>assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= $base ?>assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= $base . e(asset('assets/css/main.css')) ?>" rel="stylesheet">
<?php if ($page['preload_hero']): ?>
  <link rel="preload" as="image" href="assets/img/home/hero-media-wall-1200.webp" imagesrcset="assets/img/home/hero-media-wall-1200.webp 1200w, assets/img/home/hero-media-wall-2400.webp 2400w" imagesizes="100vw">
<?php endif; ?>

  <!-- =======================================================
  * Based on: Restaurantly (BootstrapMade) - adapted for D-HOMES
  * Template URL: https://bootstrapmade.com/restaurantly-restaurant-template/
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="<?= e(trim($page['body_class'] . ' ' . ($page['slug'] === 'index' ? 'index-page' : ''))) ?>">

  <a class="skip-link" href="#main">Skip to content</a>

  <header id="header" class="header fixed-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <?= contact_link('email', '', '<i class="bi bi-envelope" aria-hidden="true"></i>') ?>
          <?= contact_link('phone', 'ms-4', '<i class="bi bi-telephone" aria-hidden="true"></i>') ?>
        </div>
        <div class="d-none d-md-flex align-items-center">
          <span class="topbar-area"><i class="bi bi-geo-alt" aria-hidden="true"></i> Serving England, Scotland &amp; Wales</span>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="<?= $base ?>index.php" class="logo d-flex align-items-center me-auto me-xl-0">
          <!-- TBC: placeholder logo, replace with client artwork -->
          <img src="<?= $base ?>assets/img/brand/logo-mark.svg" alt="" width="36" height="36" data-placeholder="logo">
          <span class="sitename"><?= e(SITE['business_name']) ?></span>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
<?php foreach ($nav as $item): ?>
<?php if (!empty($item['children'])): ?>
            <li class="dropdown"><a href="<?= $base . e($item['href']) ?>"<?= nav_attrs($item['slug'], $page) ?>><span><?= e($item['label']) ?></span> <i class="bi bi-chevron-down toggle-dropdown" aria-hidden="true"></i></a>
              <ul>
<?php foreach ($item['children'] as [$href, $label]): ?>
                <li><a href="<?= $base . e($href) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
              </ul>
            </li>
<?php else: ?>
            <li><a href="<?= $base . e($item['href']) ?>"<?= nav_attrs($item['slug'], $page) ?>><?= e($item['label']) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
          </ul>
          <button type="button" class="mobile-nav-toggle d-xl-none bi bi-list" aria-label="Open menu" aria-expanded="false" aria-controls="navmenu"></button>
        </nav>

        <a class="btn-quote d-none d-xl-block" href="<?= $base ?>contact.php">Request a Free Quote</a>

      </div>

    </div>

  </header>
