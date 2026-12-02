<?php
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/quote-form.php';
start_secure_session();
header('Cache-Control: no-store, private');          // the page holds per-session tokens: never cache it
$tokens = quote_tokens();                             // ['csrf' => …, 'ts' => …]
$flash  = quote_take_flash();                         // set by forms/quote.php after a failed no-JS submit
$old    = $flash['old'];
$errors = $flash['errors'];
$sent   = isset($_GET['sent']);
// ?service= and ?type= pre-selection is done here, server-side, so it works without JavaScript
$preService = quote_pick($old['service'] ?? ($_GET['service'] ?? ''), QUOTE_SERVICES);
$preType    = quote_pick(ucfirst(strtolower((string)($old['property_type'] ?? ($_GET['type'] ?? '')))), QUOTE_TYPES);

$cls  = fn(string $k): string => isset($errors[$k]) ? ' is-invalid' : '';
$aria = fn(string $k): string => isset($errors[$k]) ? ' aria-invalid="true"' : '';
$val  = fn(string $k): string => e((string)($old[$k] ?? ''));
$fb   = fn(string $k, string $default): string => e($errors[$k] ?? $default);

$page = [
  'slug'           => 'contact',
  'title'          => 'Request a Free Quote | D-HOMES',
  'description'    => 'Contact D-HOMES today to discuss your project and request a quotation for media walls, wall panelling, flooring, living rooms or commercial interiors.',
  'canonical_path' => 'contact.php',
  'body_class'     => 'contact-page',
];
require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <!-- Page Title -->
    <div class="page-title dark-background position-relative" data-aos="fade" style="background-image: url(assets/img/banners/contact.webp);">
      <div class="container position-relative">
        <h1>Request a Free Quote</h1>
        <p>Contact D-HOMES today to discuss your project and request a quotation.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Contact</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-telephone flex-shrink-0" aria-hidden="true"></i>
              <div>
                <h3>Call us</h3>
                <p><?= contact_link('phone') ?></p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="250">
              <i class="bi bi-envelope flex-shrink-0" aria-hidden="true"></i>
              <div>
                <h3>Email us</h3>
                <p><?= contact_link('email') ?></p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-clock flex-shrink-0" aria-hidden="true"></i>
              <div>
                <h3>Opening hours</h3>
                <p><?= ph('opening_hours') ?></p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="350">
              <i class="bi bi-geo-alt flex-shrink-0" aria-hidden="true"></i>
              <div>
                <h3>Areas covered</h3>
                <p>England, Scotland &amp; Wales, subject to project scope and availability.</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-building flex-shrink-0" aria-hidden="true"></i>
              <div>
                <h3>Registered office</h3>
                <p><?= ph('registered_office') ?></p>
              </div>
            </div><!-- End Info Item -->
          </div>

          <div class="col-lg-8">

            <form class="quote-form" id="quote-form" action="forms/quote.php" method="post" enctype="multipart/form-data" accept-charset="UTF-8" novalidate data-aos="fade-up" data-aos-delay="200">

              <div class="form-status<?= $sent ? ' is-success' : ($flash['message'] !== '' ? ' is-error' : '') ?>" role="status" aria-live="polite"><?php
                if ($sent) { echo 'Thank you, your quote request has been sent. We\'ll be in touch soon.'; }
                elseif ($flash['message'] !== '') { echo e($flash['message']); }
              ?></div>

              <input type="hidden" name="csrf" value="<?= e($tokens['csrf']) ?>">
              <input type="hidden" name="ts" value="<?= e($tokens['ts']) ?>">
              <div class="hp-field" aria-hidden="true">
                <label for="website">Leave this field empty</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" value="">
              </div>

              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name">Full name <span class="req" aria-hidden="true">*</span></label>
                  <input type="text" class="form-control<?= $cls('name') ?>" id="name" name="name" autocomplete="name" maxlength="100" required aria-required="true" aria-describedby="name-error" value="<?= $val('name') ?>"<?= $aria('name') ?>>
                  <div class="invalid-feedback" id="name-error"><?= $fb('name', 'Please enter your name.') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="email">Email address <span class="req" aria-hidden="true">*</span></label>
                  <input type="email" class="form-control<?= $cls('email') ?>" id="email" name="email" autocomplete="email" maxlength="254" required aria-required="true" aria-describedby="email-error" value="<?= $val('email') ?>"<?= $aria('email') ?>>
                  <div class="invalid-feedback" id="email-error"><?= $fb('email', 'Please enter a valid email address.') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="phone">Phone number</label>
                  <input type="tel" class="form-control<?= $cls('phone') ?>" id="phone" name="phone" autocomplete="tel" maxlength="20" aria-describedby="phone-error" value="<?= $val('phone') ?>"<?= $aria('phone') ?>>
                  <div class="invalid-feedback" id="phone-error"><?= $fb('phone', 'Please enter a valid UK phone number, or leave it blank.') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="location">Postcode or town <span class="req" aria-hidden="true">*</span></label>
                  <input type="text" class="form-control<?= $cls('location') ?>" id="location" name="location" autocomplete="postal-code" maxlength="100" required aria-required="true" aria-describedby="location-error" value="<?= $val('location') ?>"<?= $aria('location') ?>>
                  <div class="invalid-feedback" id="location-error"><?= $fb('location', 'Please enter your postcode or town.') ?></div>
                </div>

                <div class="col-md-6">
                  <label for="service">Service required <span class="req" aria-hidden="true">*</span></label>
                  <select class="form-select<?= $cls('service') ?>" id="service" name="service" required aria-required="true" aria-describedby="service-error"<?= $aria('service') ?>>
                    <option value="">Please choose…</option>
<?php foreach (QUOTE_SERVICES as $key => $label): ?>
                    <option value="<?= e($key) ?>"<?= $preService === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
                  </select>
                  <div class="invalid-feedback" id="service-error"><?= $fb('service', 'Please choose a service.') ?></div>
                </div>

                <div class="col-md-6">
                  <fieldset class="<?= isset($errors['property_type']) ? 'is-invalid' : '' ?>"<?= $aria('property_type') ?>>
                    <legend>Property type <span class="req" aria-hidden="true">*</span></legend>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="property_type" id="type-residential" value="Residential" required<?= $preType === 'Residential' ? ' checked' : '' ?>>
                      <label class="form-check-label" for="type-residential">Residential</label>
                    </div>
                    <div class="form-check form-check-inline">
                      <input class="form-check-input" type="radio" name="property_type" id="type-commercial" value="Commercial" required<?= $preType === 'Commercial' ? ' checked' : '' ?>>
                      <label class="form-check-label" for="type-commercial">Commercial</label>
                    </div>
                    <div class="invalid-feedback" id="property_type-error"><?= $fb('property_type', 'Please choose residential or commercial.') ?></div>
                  </fieldset>
                </div>

                <div class="col-12">
                  <label for="message">Tell us about your project <span class="req" aria-hidden="true">*</span></label>
                  <textarea class="form-control<?= $cls('message') ?>" id="message" name="message" rows="6" maxlength="5000" required aria-required="true" aria-describedby="message-error"<?= $aria('message') ?>><?= $val('message') ?></textarea>
                  <div class="invalid-feedback" id="message-error"><?= $fb('message', 'Please tell us a little about your project (at least 10 characters).') ?></div>
                </div>

                <div class="col-12">
                  <label for="photos">Photos or drawings (optional)</label>
                  <input type="file" class="form-control<?= $cls('photos') ?>" id="photos" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf" aria-describedby="photos-help photos-error"<?= $aria('photos') ?>>
                  <div class="invalid-feedback" id="photos-error"><?= $fb('photos', 'Please check your files.') ?></div>
                  <!-- TBC: confirm upload limits on the host (docs/PLAN.md section 4.5) -->
                  <p class="form-text" id="photos-help">Optional: up to 3 files (JPG, PNG, WebP or PDF), max 5 MB each.</p>
                </div>

                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input<?= $cls('consent') ?>" type="checkbox" id="consent" name="consent" value="yes" required aria-required="true" aria-describedby="consent-error"<?= $aria('consent') ?>>
                    <label class="form-check-label" for="consent">I agree to D-HOMESUK LTD using these details to respond to my enquiry, as described in the <a href="privacy-policy.php">Privacy Policy</a>. <span class="req" aria-hidden="true">*</span></label>
                    <div class="invalid-feedback" id="consent-error"><?= $fb('consent', 'Please confirm you agree to the privacy policy.') ?></div>
                  </div>
                </div>

                <div class="col-12 text-center">
                  <button type="submit">Send Quote Request</button>
                </div>

              </div>
            </form><!-- End Quote Form -->

          </div>

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
