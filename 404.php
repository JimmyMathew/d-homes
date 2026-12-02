<?php
require __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = [
  'slug'           => '404',
  'title'          => 'Page Not Found | D-HOMES',
  'description'    => 'Sorry, we couldn\'t find that page.',
  'canonical_path' => '',
  'body_class'     => 'error-404-page',
  'noindex'        => true,        // always, even after launch
  'root_relative'  => true,        // served for missing URLs at any depth, so use root-relative URLs here
];
require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <section class="error-page section">
      <div class="container" data-aos="fade-up">
        <h1>Page not found</h1>
        <p>Sorry, we couldn't find that page.</p>
        <div class="cta-btn-group justify-content-center mt-4">
          <a href="/index.php" class="cta-btn">Back to Home</a>
          <a href="/contact.php" class="cta-btn">Request a Free Quote</a>
        </div>
      </div>
    </section>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
