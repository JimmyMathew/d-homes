<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
  'slug'           => 'index',
  'title'          => 'D-HOMES | Interior Design & Installation – England, Scotland & Wales',
  'description'    => 'D-HOMESUK LTD provides professional interior design and installation across England, Scotland and Wales – media walls, wall panelling, flooring and commercial interiors.',
  'canonical_path' => '',
  'body_class'     => 'home-page',
  'preload_hero'   => true,
];

// TBC: logo is added once client artwork exists
$ld = [
  '@context'      => 'https://schema.org',
  '@type'         => 'HomeAndConstructionBusiness',
  'name'          => SITE['legal_name'],
  'alternateName' => SITE['business_name'],
  'description'   => 'Professional interior design and installation services across England, Scotland and Wales.',
  'url'           => url(''),
  'areaServed'    => [
    ['@type' => 'AdministrativeArea', 'name' => 'England'],
    ['@type' => 'AdministrativeArea', 'name' => 'Scotland'],
    ['@type' => 'AdministrativeArea', 'name' => 'Wales'],
  ],
  'knowsAbout'    => ['Media walls', 'Decorative wall panelling', 'Flooring', 'Living room interiors', 'Commercial interiors'],
];
// Empty details are omitted (never emit placeholder text into JSON)
if (SITE['phone'] !== '') { $ld['telephone'] = SITE['phone']; }
if (SITE['email'] !== '') { $ld['email'] = SITE['email']; }
if (SITE['address'] !== '') { $ld['address'] = ['@type' => 'PostalAddress', 'streetAddress' => SITE['address']]; }
if (SITE['opening_hours'] !== '') { $ld['openingHours'] = SITE['opening_hours']; }
if (!empty(SITE['social'])) { $ld['sameAs'] = array_values(SITE['social']); }

require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/home/hero-media-wall-2400.webp"
           srcset="assets/img/home/hero-media-wall-1200.webp 1200w, assets/img/home/hero-media-wall-2400.webp 2400w"
           sizes="100vw" width="2400" height="1350" fetchpriority="high" decoding="async"
           alt="Contemporary oak slatted media wall with warm LED shelving (example image)" data-placeholder="image">

      <div class="container">
        <div class="row">
          <div class="col-lg-8 col-xl-7 d-flex flex-column align-items-center align-items-lg-start">
            <!-- TBC: draft copy, client to approve -->
            <p class="hero-eyebrow" data-placeholder="copy" data-aos="fade-up">Interior Design &amp; Installation</p>
            <h1 data-aos="fade-up" data-aos-delay="100">Welcome to <span>D-HOMESUK LTD</span></h1>
            <p data-aos="fade-up" data-aos-delay="200">Professional interior design and installation services across England, Scotland and Wales.</p>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
              <a href="contact.php" class="cta-btn">Request a Free Quote</a>
              <a href="services.php" class="cta-btn">Explore Our Services</a>
            </div>
          </div>
        </div>
      </div>

      <a href="#intro" class="hero-scroll" aria-label="Scroll to content"><i class="bi bi-chevron-down" aria-hidden="true"></i></a>

    </section><!-- /Hero Section -->

    <!-- Intro Section -->
    <section id="intro" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-6 order-1 order-lg-2">
            <img src="assets/img/home/intro-living-room.webp" class="img-fluid about-img" width="1200" height="900" loading="lazy" decoding="async"
                 alt="Living room with a timber panelled fireplace wall (example image)" data-placeholder="image">
          </div>
          <div class="col-lg-6 order-2 order-lg-1 content">
            <!-- TBC: draft copy, client to approve -->
            <h2 data-placeholder="copy">Stylish, functional interiors</h2>
            <p class="fst-italic">
              We specialise in creating stylish, functional residential and commercial interiors, with a focus on quality finishes, thoughtful design and precision installation.
            </p>
            <ul>
              <li><i class="bi bi-check2-all" aria-hidden="true"></i> <span>Quality finishes</span></li>
              <li><i class="bi bi-check2-all" aria-hidden="true"></i> <span>Thoughtful design</span></li>
              <li><i class="bi bi-check2-all" aria-hidden="true"></i> <span>Precision installation</span></li>
              <li><i class="bi bi-check2-all" aria-hidden="true"></i> <span>Residential and commercial interiors</span></li>
            </ul>
            <p><a href="services.php" class="text-link">Explore Our Services &rarr;</a></p>
          </div>
        </div>

      </div>

    </section><!-- /Intro Section -->

    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Our Services</span>
        <!-- TBC: draft heading, client to approve -->
        <h2 data-placeholder="copy">What we do</h2>
      </div>

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article class="service-card">
              <img src="assets/img/services/media-wall.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Oak slatted media wall with a wall-mounted TV (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-tv service-icon" aria-hidden="true"></i>
                <h3>Media Walls &amp; Living Room Interiors</h3>
                <p>Transform your living space with contemporary media wall solutions, decorative finishes and thoughtfully designed interior features.</p>
                <a href="services.php#media-walls" class="more stretched-link">Learn more &rarr;</a>
              </div>
            </article>
          </div><!-- Service card -->

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <article class="service-card">
              <img src="assets/img/services/wall-panelling.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Warm timber fluted wall panelling with a pendant light (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-columns-gap service-icon" aria-hidden="true"></i>
                <h3>Decorative Wall Panelling</h3>
                <p>Add texture, character and elegance to your interiors with modern wall panelling and feature wall installations.</p>
                <a href="services.php#wall-panelling" class="more stretched-link">Learn more &rarr;</a>
              </div>
            </article>
          </div><!-- Service card -->

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <article class="service-card">
              <img src="assets/img/services/flooring.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Herringbone timber flooring in a bright room (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-grid-3x3 service-icon" aria-hidden="true"></i>
                <h3>Flooring</h3>
                <!-- TBC: client has not supplied flooring copy -->
                <p data-placeholder="copy">[Draft] Complete your space with flooring installed to a high standard, chosen to suit the style and everyday use of your room.</p>
                <a href="services.php#flooring" class="more stretched-link">Learn more &rarr;</a>
              </div>
            </article>
          </div><!-- Service card -->

          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <article class="service-card">
              <img src="assets/img/services/commercial-fit-out.webp" width="1200" height="900" loading="lazy" decoding="async"
                   alt="Timber-clad office with warm shelf lighting (example image)" data-placeholder="image">
              <div class="card-body-dh">
                <i class="bi bi-buildings service-icon" aria-hidden="true"></i>
                <h3>Office &amp; Commercial Interiors</h3>
                <p>Create welcoming, practical and professional business environments with interior design and installation solutions tailored to your space.</p>
                <a href="commercial-interiors.php" class="more stretched-link">Learn more &rarr;</a>
              </div>
            </article>
          </div><!-- Service card -->

        </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Featured Work Section -->
    <section id="featured-work" class="featured-work section">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Our Projects</span>
        <h2>Featured work</h2>
      </div>

      <div class="container">

        <!-- TBC: remove this notice once real project photos are supplied -->
        <p class="placeholder-note" data-placeholder="notice"><i class="bi bi-info-circle" aria-hidden="true"></i> Example imagery shown. D-HOMES project photographs coming soon.</p>

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <a href="projects.php" class="project-thumb">
              <img src="assets/img/projects/media-walls-01-thumb.webp" width="800" height="600" loading="lazy" decoding="async"
                   alt="Fluted media wall with floating shelves and pendant light (example image)" data-placeholder="image">
              <span class="caption"><span class="cat">Media Walls</span><span class="title" data-placeholder="copy">[Project title TBC]</span></span>
            </a>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="150">
            <a href="projects.php" class="project-thumb">
              <img src="assets/img/projects/wall-panelling-01-thumb.webp" width="800" height="600" loading="lazy" decoding="async"
                   alt="Slatted timber wall panelling beside a yellow armchair (example image)" data-placeholder="image">
              <span class="caption"><span class="cat">Wall Panelling</span><span class="title" data-placeholder="copy">[Project title TBC]</span></span>
            </a>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <a href="projects.php" class="project-thumb">
              <img src="assets/img/projects/flooring-01-thumb.webp" width="800" height="600" loading="lazy" decoding="async"
                   alt="Herringbone oak flooring with a woven rug (example image)" data-placeholder="image">
              <span class="caption"><span class="cat">Flooring</span><span class="title" data-placeholder="copy">[Project title TBC]</span></span>
            </a>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="250">
            <a href="projects.php" class="project-thumb">
              <img src="assets/img/projects/living-rooms-01-thumb.webp" width="800" height="600" loading="lazy" decoding="async"
                   alt="Living room with panelled walls and a curved cream sofa (example image)" data-placeholder="image">
              <span class="caption"><span class="cat">Living Rooms</span><span class="title" data-placeholder="copy">[Project title TBC]</span></span>
            </a>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <a href="projects.php" class="project-thumb">
              <img src="assets/img/projects/commercial-01-thumb.webp" width="800" height="600" loading="lazy" decoding="async"
                   alt="Timber and glass partitioned office (example image)" data-placeholder="image">
              <span class="caption"><span class="cat">Commercial</span><span class="title" data-placeholder="copy">[Project title TBC]</span></span>
            </a>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="350">
            <a href="projects.php" class="project-thumb">
              <img src="assets/img/projects/media-walls-02-thumb.webp" width="800" height="600" loading="lazy" decoding="async"
                   alt="Oak panelled media wall with a large TV (example image)" data-placeholder="image">
              <span class="caption"><span class="cat">Media Walls</span><span class="title" data-placeholder="copy">[Project title TBC]</span></span>
            </a>
          </div>

        </div>

        <div class="text-center mt-5">
          <a href="projects.php" class="cta-btn">View All Projects</a>
        </div>

      </div>

    </section><!-- /Featured Work Section -->

    <!-- Why Choose Section -->
    <section id="why-choose" class="why-us section light-background">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Why D-HOMES</span>
        <h2>Why Choose D-HOMES?</h2>
      </div>

      <div class="container">

        <div class="row mb-5">
          <div class="col-lg-9 mx-auto text-center" data-aos="fade-up">
            <p>At D-HOMES, we believe every space deserves attention to detail. Our approach combines design, practicality and installation expertise to help bring your vision to life.</p>
            <p class="mb-0">From initial ideas through to the finished installation, we aim to deliver attractive, functional spaces suited to your requirements.</p>
          </div>
        </div>

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-item">
              <span>01</span>
              <h3>Attention to detail</h3>
              <!-- TBC: draft copy, client to approve -->
              <p data-placeholder="copy">[Draft] Every space deserves care, from planning and finishes to the final fixings.</p>
            </div>
          </div><!-- Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card-item">
              <span>02</span>
              <h3>Design &amp; practicality</h3>
              <!-- TBC: draft copy, client to approve -->
              <p data-placeholder="copy">[Draft] Interiors that look good and work well for the way you live or do business.</p>
            </div>
          </div><!-- Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card-item">
              <span>03</span>
              <h3>Installation expertise</h3>
              <!-- TBC: draft copy, client to approve -->
              <p data-placeholder="copy">[Draft] From initial ideas through to the finished installation, one team sees your project through.</p>
            </div>
          </div><!-- Card Item -->

        </div>

      </div>

    </section><!-- /Why Choose Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Testimonials</span>
        <h2>What our customers say</h2>
      </div>

      <div class="container">

        <!-- TBC: SAMPLE testimonials for the client preview only. Replace with real reviews that the customers have
             agreed to publish (fake reviews are banned by the UK DMCC Act 2024). Remove this section if there are none. -->
        <div class="row gy-5">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="testimonial-item" data-placeholder="sample">
              <p>
                <i class="bi bi-quote quote-icon-left" aria-hidden="true"></i>
                <span>The media wall has completely transformed our living room. The team were tidy, on time, and the finish is superb. We couldn't be happier.</span>
                <i class="bi bi-quote quote-icon-right" aria-hidden="true"></i>
              </p>
              <span class="testimonial-avatar" aria-hidden="true">SM</span>
              <strong class="testimonial-name">Sarah M.</strong>
              <span class="testimonial-role">Homeowner, Leeds</span>
            </div>
          </div><!-- End testimonial item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="testimonial-item" data-placeholder="sample">
              <p>
                <i class="bi bi-quote quote-icon-left" aria-hidden="true"></i>
                <span>From the first visit to the final fitting, everything was explained clearly. Our new herringbone floor looks fantastic and was fitted with real care.</span>
                <i class="bi bi-quote quote-icon-right" aria-hidden="true"></i>
              </p>
              <span class="testimonial-avatar" aria-hidden="true">JT</span>
              <strong class="testimonial-name">James &amp; Emma T.</strong>
              <span class="testimonial-role">Homeowners, Bristol</span>
            </div>
          </div><!-- End testimonial item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="testimonial-item" data-placeholder="sample">
              <p>
                <i class="bi bi-quote quote-icon-left" aria-hidden="true"></i>
                <span>They fitted out our reception area with minimal disruption to the business. Clients comment on it every time they visit.</span>
                <i class="bi bi-quote quote-icon-right" aria-hidden="true"></i>
              </p>
              <span class="testimonial-avatar" aria-hidden="true">DR</span>
              <strong class="testimonial-name">David R.</strong>
              <span class="testimonial-role">Office Manager, Glasgow</span>
            </div>
          </div><!-- End testimonial item -->

        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Coverage Section -->
    <section id="coverage" class="coverage section light-background">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Where we work</span>
        <h2>Serving England, Scotland &amp; Wales</h2>
        <p class="section-intro">D-HOMESUK LTD provides interior design and installation services throughout Great Britain, subject to project scope and availability.</p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="nation-tile">
              <i class="bi bi-geo-alt" aria-hidden="true"></i>
              <h3>England</h3>
              <p data-placeholder="copy">[Areas covered TBC]</p>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
            <div class="nation-tile">
              <i class="bi bi-geo-alt" aria-hidden="true"></i>
              <h3>Scotland</h3>
              <p data-placeholder="copy">[Areas covered TBC]</p>
            </div>
          </div>
          <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="nation-tile">
              <i class="bi bi-geo-alt" aria-hidden="true"></i>
              <h3>Wales</h3>
              <p data-placeholder="copy">[Areas covered TBC]</p>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Coverage Section -->

<?php require __DIR__ . '/includes/cta-band.php'; ?>

  </main>

  <?= json_ld($ld) ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
