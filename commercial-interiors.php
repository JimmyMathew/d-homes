<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
  'slug'           => 'commercial',
  'title'          => 'Commercial Interiors | D-HOMES',
  'description'    => 'Office and commercial interior design and installation for offices, reception areas, workplaces and business premises across England, Scotland and Wales.',
  'canonical_path' => 'commercial-interiors.php',
  'body_class'     => 'commercial-page',
];
$cta_heading = 'Discuss your commercial project';   // TBC: draft heading, client to approve
$cta_quote_href = 'contact.php?service=commercial&type=commercial';
require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <!-- Page Title -->
    <div class="page-title dark-background position-relative" data-aos="fade" style="background-image: url(assets/img/banners/commercial.webp);">
      <div class="container position-relative">
        <h1>Commercial Interiors</h1>
        <p>Create welcoming, practical and professional business environments with interior design and installation solutions tailored to your space.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Commercial Interiors</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Intro -->
    <section id="commercial-intro" class="about section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6 order-1 order-lg-2">
            <img src="assets/img/services/commercial-fit-out.webp" class="img-fluid about-img" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Timber-clad office with warm shelf lighting (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6 order-2 order-lg-1 content">
            <h2>Offices, reception areas, workplaces and business premises</h2>
            <!-- TBC: draft copy adapted from the client's "Why Choose D-HOMES" text, client to approve -->
            <p data-placeholder="copy">At D-HOMES, we believe every space deserves attention to detail. Our approach combines design, practicality and installation expertise to help bring your vision to life.</p>
            <p data-placeholder="copy">From initial ideas through to the finished installation, we aim to deliver attractive, functional spaces suited to your requirements.</p>
          </div>
        </div>
      </div>
    </section><!-- /Intro -->

    <!-- Sectors -->
    <section id="sectors" class="sectors section light-background">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">What we fit out</span>
        <!-- TBC: draft heading, client to approve -->
        <h2 data-placeholder="copy">Spaces we work in</h2>
      </div>

      <div class="container">
        <div class="row gy-4">

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article class="sector-card">
              <img src="assets/img/commercial/offices.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Office with built-in timber shelving and warm lighting (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-briefcase service-icon" aria-hidden="true"></i>
                <h3>Offices</h3>
                <!-- TBC: draft copy, client to approve -->
                <p data-placeholder="copy">[Draft] Practical, professional office interiors designed around how your team works.</p>
              </div>
            </article>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <article class="sector-card">
              <img src="assets/img/commercial/reception.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Reception area with a timber slatted feature wall and stone desk (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-person-badge service-icon" aria-hidden="true"></i>
                <h3>Reception Areas</h3>
                <!-- TBC: draft copy, client to approve -->
                <p data-placeholder="copy">[Draft] Make a strong first impression with feature walls, panelling and considered finishes.</p>
              </div>
            </article>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <article class="sector-card">
              <img src="assets/img/commercial/workplaces.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Meeting space with a slatted timber partition (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-people service-icon" aria-hidden="true"></i>
                <h3>Workplaces</h3>
                <!-- TBC: draft copy, client to approve -->
                <p data-placeholder="copy">[Draft] Functional interiors for staff areas, meeting spaces and shared workplaces.</p>
              </div>
            </article>
          </div>

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <article class="sector-card">
              <img src="assets/img/commercial/business-premises.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Retail interior with curved timber shelving (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-shop service-icon" aria-hidden="true"></i>
                <h3>Business Premises</h3>
                <!-- TBC: draft copy, client to approve -->
                <p data-placeholder="copy">[Draft] Interior design and installation for shops, studios and other business premises.</p>
              </div>
            </article>
          </div>

        </div>
      </div>

    </section><!-- /Sectors -->

    <!-- Our approach -->
    <section id="approach" class="approach section">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Our approach</span>
        <!-- TBC: draft heading, client to approve -->
        <h2 data-placeholder="copy">From initial ideas to the finished installation</h2>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <!-- TBC: confirm quote/survey process steps with client -->
        <ol class="process-steps">
          <li class="step">
            <span class="step-icon"><i class="bi bi-lightbulb" aria-hidden="true"></i></span>
            <h3>Initial ideas</h3>
            <p data-placeholder="copy">[Draft] We talk through your space, your requirements and what you want it to achieve.</p>
          </li>
          <li class="step">
            <span class="step-icon"><i class="bi bi-rulers" aria-hidden="true"></i></span>
            <h3>Design</h3>
            <p data-placeholder="copy">[Draft] Thoughtful design that balances good looks with how the space really works.</p>
          </li>
          <li class="step">
            <span class="step-icon"><i class="bi bi-tools" aria-hidden="true"></i></span>
            <h3>Installation</h3>
            <p data-placeholder="copy">[Draft] Precise installation through to the finished space.</p>
          </li>
        </ol>

        <div class="text-center mt-5">
          <a href="projects.php?filter=commercial" class="cta-btn">View Commercial Projects</a>
        </div>
      </div>

    </section><!-- /Our approach -->

<?php require __DIR__ . '/includes/cta-band.php'; ?>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
