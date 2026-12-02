<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
  'slug'           => 'projects',
  'title'          => 'Our Projects | D-HOMES',
  'description'    => 'A selection of completed interiors, installation details and before-and-after transformations: media walls, wall panelling, flooring, living rooms and commercial spaces.',
  'canonical_path' => 'projects.php',
  'body_class'     => 'projects-page',
];

// Example projects (stock photography placeholders). Phase 2: replace with the client's real projects.
$projects = [
  ['media-walls',    'Media Walls',    'media-walls-01',    'Fluted media wall with floating shelves and pendant light'],
  ['media-walls',    'Media Walls',    'media-walls-02',    'Oak panelled media wall with a large TV'],
  ['wall-panelling', 'Wall Panelling', 'wall-panelling-01', 'Slatted timber wall panelling beside a yellow armchair'],
  ['wall-panelling', 'Wall Panelling', 'wall-panelling-02', 'Close-up of warm timber wall slats'],
  ['flooring',       'Flooring',       'flooring-01',       'Herringbone oak flooring with a woven rug'],
  ['flooring',       'Flooring',       'flooring-02',       'Weathered oak floorboards laid on the diagonal'],
  ['living-rooms',   'Living Rooms',   'living-rooms-01',   'Living room with panelled walls and a curved cream sofa'],
  ['commercial',     'Commercial',     'commercial-01',     'Timber and glass partitioned office'],
  ['commercial',     'Commercial',     'commercial-02',     'Reception desk with a slatted timber wall and plants'],
];

require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <!-- Page Title -->
    <div class="page-title dark-background position-relative" data-aos="fade" style="background-image: url(assets/img/banners/projects.webp);">
      <div class="container position-relative">
        <h1>Our Projects</h1>
        <!-- TBC: draft copy, client to approve -->
        <p data-placeholder="copy">[Draft] A selection of completed interiors, installation details and before-and-after transformations.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Our Projects</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Projects -->
    <section id="projects" class="projects section">

      <div class="container">

        <!-- TBC: remove this notice once real project photos are supplied -->
        <p class="placeholder-note" data-placeholder="notice"><i class="bi bi-info-circle" aria-hidden="true"></i> Example imagery shown while we prepare our project portfolio. Real D-HOMES projects, installation details and before-and-after photos coming soon.</p>

        <div class="project-filters" role="group" aria-label="Filter projects">
          <button type="button" data-filter="*" class="filter-active" aria-pressed="true">All</button>
          <button type="button" data-filter="media-walls" aria-pressed="false">Media Walls</button>
          <button type="button" data-filter="wall-panelling" aria-pressed="false">Wall Panelling</button>
          <button type="button" data-filter="flooring" aria-pressed="false">Flooring</button>
          <button type="button" data-filter="living-rooms" aria-pressed="false">Living Rooms</button>
          <button type="button" data-filter="commercial" aria-pressed="false">Commercial</button>
        </div>

        <div class="row gy-4 project-grid" aria-live="polite">
<?php foreach ($projects as $i => [$cat, $catLabel, $file, $alt]): $n = sprintf('%02d', $i + 1); ?>
          <article class="col-lg-4 col-md-6 project-item" data-category="<?= e($cat) ?>">
            <div class="project-card">
              <a href="assets/img/projects/<?= e($file) ?>.webp" class="glightbox" data-gallery="project-<?= $n ?>" data-glightbox="title: [Project title TBC]; description: Example image – placeholder">
                <img src="assets/img/projects/<?= e($file) ?>-thumb.webp" alt="<?= e($alt) ?> (example image)" width="800" height="600" loading="lazy" decoding="async" data-placeholder="image">
              </a>
              <div class="project-body">
                <span class="project-cat"><?= e($catLabel) ?></span>
                <!-- TBC: real project details from the client -->
                <h3 data-placeholder="copy">[Project title TBC]</h3>
                <dl class="project-meta" data-placeholder="copy">
                  <div><dt>Location</dt><dd>[TBC]</dd></div>
                  <div><dt>Scope</dt><dd>[TBC]</dd></div>
                  <div><dt>Materials &amp; finishes</dt><dd>[TBC]</dd></div>
                  <div><dt>Duration</dt><dd>[TBC]</dd></div>
                </dl>
              </div>
            </div>
          </article>
<?php endforeach; ?>
        </div>

      </div>

    </section><!-- /Projects -->

    <!-- Before & After -->
    <section id="before-after" class="before-after section light-background">

      <div class="container section-title" data-aos="fade-up">
        <span class="section-label">Transformations</span>
        <h2>Before &amp; After</h2>
        <!-- TBC: replace with real before/after photos from the client -->
        <p class="section-intro" data-placeholder="notice">Demonstration only. Placeholder images; the 'before' is a processed version of the same stock photo.</p>
      </div>

      <div class="container">
        <div class="row gy-5">

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <figure class="ba-slider" style="--pos:50%">
              <div class="ba-frame">
                <img class="ba-img ba-after" src="assets/img/projects/before-after/ba-01-after.webp" alt="After: living room with a white panelled TV wall and timber sideboard (example image)" width="1600" height="1000" loading="lazy" decoding="async" data-placeholder="image">
                <img class="ba-img ba-before" src="assets/img/projects/before-after/ba-01-before.webp" alt="Before: the same room prior to installation (demonstration image)" width="1600" height="1000" loading="lazy" decoding="async" data-placeholder="image">
                <span class="ba-label ba-label-before" aria-hidden="true">Before</span>
                <span class="ba-label ba-label-after" aria-hidden="true">After</span>
                <span class="ba-handle" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
                <input type="range" class="ba-range" min="0" max="100" value="50" aria-label="Before and after comparison – move to reveal the before image">
              </div>
              <figcaption data-placeholder="copy">[Project / location TBC]</figcaption>
            </figure>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <figure class="ba-slider" style="--pos:50%">
              <div class="ba-frame">
                <img class="ba-img ba-after" src="assets/img/projects/before-after/ba-02-after.webp" alt="After: living room with a timber slatted media wall (example image)" width="1600" height="1000" loading="lazy" decoding="async" data-placeholder="image">
                <img class="ba-img ba-before" src="assets/img/projects/before-after/ba-02-before.webp" alt="Before: the same room prior to installation (demonstration image)" width="1600" height="1000" loading="lazy" decoding="async" data-placeholder="image">
                <span class="ba-label ba-label-before" aria-hidden="true">Before</span>
                <span class="ba-label ba-label-after" aria-hidden="true">After</span>
                <span class="ba-handle" aria-hidden="true"><i class="bi bi-arrow-left-right"></i></span>
                <input type="range" class="ba-range" min="0" max="100" value="50" aria-label="Before and after comparison – move to reveal the before image">
              </div>
              <figcaption data-placeholder="copy">[Project / location TBC]</figcaption>
            </figure>
          </div>

        </div>
      </div>

    </section><!-- /Before & After -->

<?php require __DIR__ . '/includes/cta-band.php'; ?>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
