<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
  'slug'           => 'services',
  'title'          => 'Our Services | D-HOMES',
  'description'    => 'Media walls, decorative wall panelling, flooring, living room interiors and commercial fit-outs. D-HOMESUK LTD designs and installs across England, Scotland and Wales.',
  'canonical_path' => 'services.php',
  'body_class'     => 'services-page',
];
require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <!-- Page Title -->
    <div class="page-title dark-background position-relative" data-aos="fade" style="background-image: url(assets/img/banners/services.webp);">
      <div class="container position-relative">
        <h1>Our Services</h1>
        <p>We specialise in creating stylish, functional residential and commercial interiors, with a focus on quality finishes, thoughtful design and precision installation.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Our Services</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Jump links -->
    <nav class="service-jump" aria-label="Services on this page">
      <div class="container">
        <ul>
          <li><a href="#media-walls">Media Walls</a></li>
          <li><a href="#wall-panelling">Wall Panelling</a></li>
          <li><a href="#flooring">Flooring</a></li>
          <li><a href="#living-rooms">Living Room Interiors</a></li>
          <li><a href="#commercial-fit-outs">Commercial Fit-Outs</a></li>
        </ul>
      </div>
    </nav>

    <!-- Media Walls -->
    <section id="media-walls" class="service-detail section">
      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6" data-aos="fade-up">
            <img src="assets/img/services/media-wall.webp" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Oak slatted media wall with a wall-mounted TV (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <span class="service-label"><i class="bi bi-tv" aria-hidden="true"></i> Living Spaces</span>
            <h2>Media Walls</h2>
            <p>Transform your living space with contemporary media wall solutions, decorative finishes and thoughtfully designed interior features.</p>
            <!-- TBC: ask client what this service typically includes (materials, finishes, lighting, typical timescale) -->
            <ul class="check-list" data-placeholder="copy"><li><i class="bi bi-check2" aria-hidden="true"></i> <span>[Typical inclusions TBC]</span></li></ul>
            <a href="contact.php?service=media-wall" class="cta-btn">Request a quote for this service</a>
          </div>
        </div>
      </div>
    </section><!-- /Media Walls -->

    <!-- Wall Panelling -->
    <section id="wall-panelling" class="service-detail section light-background">
      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6 order-lg-2" data-aos="fade-up">
            <img src="assets/img/services/wall-panelling.webp" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Warm timber fluted wall panelling with a pendant light (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6 order-lg-1" data-aos="fade-up" data-aos-delay="100">
            <span class="service-label"><i class="bi bi-columns-gap" aria-hidden="true"></i> Feature Walls</span>
            <h2>Decorative Wall Panelling</h2>
            <p>Add texture, character and elegance to your interiors with modern wall panelling and feature wall installations.</p>
            <!-- TBC: ask client what this service typically includes (materials, finishes, lighting, typical timescale) -->
            <ul class="check-list" data-placeholder="copy"><li><i class="bi bi-check2" aria-hidden="true"></i> <span>[Typical inclusions TBC]</span></li></ul>
            <a href="contact.php?service=wall-panelling" class="cta-btn">Request a quote for this service</a>
          </div>
        </div>
      </div>
    </section><!-- /Wall Panelling -->

    <!-- Flooring -->
    <section id="flooring" class="service-detail section">
      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6" data-aos="fade-up">
            <img src="assets/img/services/flooring.webp" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Herringbone timber flooring in a bright room (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <span class="service-label"><i class="bi bi-grid-3x3" aria-hidden="true"></i> Floors</span>
            <h2>Flooring</h2>
            <!-- TBC: client has not supplied flooring copy -->
            <p data-placeholder="copy">[Draft] Complete your space with flooring installed to a high standard, chosen to suit the style and everyday use of your room.</p>
            <!-- TBC: ask client what this service typically includes (floor types, finishes, typical timescale) -->
            <ul class="check-list" data-placeholder="copy"><li><i class="bi bi-check2" aria-hidden="true"></i> <span>[Typical inclusions TBC]</span></li></ul>
            <a href="contact.php?service=flooring" class="cta-btn">Request a quote for this service</a>
          </div>
        </div>
      </div>
    </section><!-- /Flooring -->

    <!-- Living Room Interiors -->
    <section id="living-rooms" class="service-detail section light-background">
      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6 order-lg-2" data-aos="fade-up">
            <img src="assets/img/services/living-room.webp" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Contemporary living room with a curved sofa and timber media wall (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6 order-lg-1" data-aos="fade-up" data-aos-delay="100">
            <span class="service-label"><i class="bi bi-house-heart" aria-hidden="true"></i> Home Interiors</span>
            <h2>Living Room Interiors</h2>
            <!-- TBC: client has not supplied separate living room copy -->
            <p data-placeholder="copy">[Draft] Bring your living room together with coordinated interior features, finishes and installations designed around how you use the space.</p>
            <!-- TBC: ask client what this service typically includes (materials, finishes, lighting, typical timescale) -->
            <ul class="check-list" data-placeholder="copy"><li><i class="bi bi-check2" aria-hidden="true"></i> <span>[Typical inclusions TBC]</span></li></ul>
            <a href="contact.php?service=living-room" class="cta-btn">Request a quote for this service</a>
          </div>
        </div>
      </div>
    </section><!-- /Living Room Interiors -->

    <!-- Commercial Fit-Outs -->
    <section id="commercial-fit-outs" class="service-detail section">
      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6" data-aos="fade-up">
            <img src="assets/img/services/commercial-fit-out.webp" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Timber-clad office with warm shelf lighting (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <span class="service-label"><i class="bi bi-buildings" aria-hidden="true"></i> Business</span>
            <h2>Commercial Fit-Outs</h2>
            <p>Create welcoming, practical and professional business environments with interior design and installation solutions tailored to your space.</p>
            <!-- TBC: ask client what this service typically includes (materials, finishes, lighting, typical timescale) -->
            <ul class="check-list" data-placeholder="copy"><li><i class="bi bi-check2" aria-hidden="true"></i> <span>[Typical inclusions TBC]</span></li></ul>
            <div class="cta-btn-group">
              <a href="contact.php?service=commercial&amp;type=commercial" class="cta-btn">Request a quote for this service</a>
              <a href="commercial-interiors.php" class="cta-btn">Explore Commercial Interiors</a>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Commercial Fit-Outs -->

<?php require __DIR__ . '/includes/cta-band.php'; ?>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
