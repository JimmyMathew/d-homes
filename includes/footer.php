<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/** Site footer, scroll-top button and scripts. Uses $base from header.php. */

$social_icons = [
    'instagram' => 'bi-instagram',
    'facebook'  => 'bi-facebook',
    'linkedin'  => 'bi-linkedin',
    'x'         => 'bi-twitter-x',
    'twitter'   => 'bi-twitter-x',
    'tiktok'    => 'bi-tiktok',
    'youtube'   => 'bi-youtube',
    'pinterest' => 'bi-pinterest',
];
?>

  <footer id="footer" class="footer">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="<?= $base ?>index.php" class="logo d-flex align-items-center">
            <span class="sitename"><?= e(SITE['business_name']) ?></span>
          </a>
          <p>Professional interior design and installation services across England, Scotland and Wales.</p>
          <div class="footer-contact pt-3">
            <p><strong>Phone:</strong> <?= contact_link('phone') ?></p>
            <p><strong>Email:</strong> <?= contact_link('email') ?></p>
          </div>
          <!-- TBC: social accounts (Instagram/Facebook/LinkedIn?) – do not show empty icons -->
<?php if (!empty(SITE['social'])): ?>
          <div class="social-links d-flex mt-4">
<?php foreach (SITE['social'] as $name => $link): ?>
            <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst((string)$name)) ?>"><i class="bi <?= e($social_icons[strtolower((string)$name)] ?? 'bi-link-45deg') ?>" aria-hidden="true"></i></a>
<?php endforeach; ?>
          </div>
<?php endif; ?>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="<?= $base ?>services.php#media-walls">Media Walls</a></li>
            <li><a href="<?= $base ?>services.php#wall-panelling">Wall Panelling</a></li>
            <li><a href="<?= $base ?>services.php#flooring">Flooring</a></li>
            <li><a href="<?= $base ?>services.php#living-rooms">Living Room Interiors</a></li>
            <li><a href="<?= $base ?>services.php#commercial-fit-outs">Commercial Fit-Outs</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Company</h4>
          <ul>
            <li><a href="<?= $base ?>commercial-interiors.php">Commercial Interiors</a></li>
            <li><a href="<?= $base ?>projects.php">Our Projects</a></li>
            <li><a href="<?= $base ?>index.php#testimonials">Testimonials</a></li>
            <li><a href="<?= $base ?>contact.php">Request a Quote</a></li>
            <li><a href="<?= $base ?>privacy-policy.php">Privacy Policy</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12 footer-cta">
          <h4>Start your project</h4>
          <p>Contact D-HOMES today to discuss your project and request a quotation.</p>
          <a href="<?= $base ?>contact.php" class="cta-btn">Request a Free Quote</a>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <?= date('Y') ?> <strong class="px-1 sitename"><?= e(SITE['legal_name']) ?></strong> <span>All Rights Reserved</span></p>
      <p class="legal-line"><?= e(SITE['legal_name']) ?> is registered in <?= ph('registered_in') ?>, company no. <?= ph('company_number') ?>. Registered office: <?= ph('registered_office') ?>.</p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- TBC: credit may be removed only once a BootstrapMade Pro licence is purchased -->
        Designed by <a href="https://bootstrapmade.com/" rel="noopener">BootstrapMade</a> Distributed by <a href="https://themewagon.com" target="_blank" rel="noopener">ThemeWagon</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Back to top"><i class="bi bi-arrow-up-short" aria-hidden="true"></i></a>

  <!-- Vendor JS Files -->
  <script src="<?= $base ?>assets/vendor/aos/aos.js"></script>
  <script src="<?= $base ?>assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="<?= $base . e(asset('assets/js/main.js')) ?>"></script>

</body>

</html>
