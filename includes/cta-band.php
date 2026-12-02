<?php
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) { http_response_code(404); exit; }

/**
 * "Start Your Project" band, shared by home, services, commercial and projects.
 * Optional variables set before the require: $cta_heading, $cta_quote_href.
 */
$cta_heading = $cta_heading ?? 'Start Your Project';
$cta_quote_href = $cta_quote_href ?? 'contact.php';
?>
    <!-- Start Your Project -->
    <section id="start-project" class="cta-band section dark-background">

      <img class="cta-bg" src="assets/img/home/cta-band-bg.webp" alt="" width="1920" height="800" loading="lazy" decoding="async" data-placeholder="image">

      <div class="container" data-aos="fade-up">
        <h2><?= e($cta_heading) ?></h2>
        <p>Planning a new media wall, upgrading your flooring, refreshing your living room or transforming your commercial premises? Contact D-HOMES today to discuss your project and request a quotation.</p>
        <div class="cta-btn-group justify-content-center">
          <a href="<?= e($cta_quote_href) ?>" class="cta-btn">Request a Free Quote</a>
          <?= contact_link('phone', 'cta-btn', 'Call') ?>
        </div>
      </div>

    </section><!-- /Start Your Project -->
