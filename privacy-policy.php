<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
  'slug'           => 'privacy',
  'title'          => 'Privacy Policy | D-HOMES',
  'description'    => 'How D-HOMESUK LTD collects, uses and protects the personal information you share when you request a quote through this website.',
  'canonical_path' => 'privacy-policy.php',
  'body_class'     => 'privacy-page',
];
require __DIR__ . '/includes/header.php';
?>

  <main id="main" class="main">

    <!-- Page Title -->
    <div class="page-title dark-background position-relative" data-aos="fade" style="background-image: url(assets/img/banners/contact.webp);">
      <div class="container position-relative">
        <h1>Privacy Policy</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Privacy Policy</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <section id="privacy" class="section">
      <div class="container legal-copy">

        <!-- TBC: this is a draft for the client / their legal adviser to review before publication -->
        <p class="placeholder-note" data-placeholder="legal"><i class="bi bi-info-circle" aria-hidden="true"></i> DRAFT – for review by the client/legal adviser before publication.</p>

        <h2>Who we are</h2>
        <p><?= e(SITE['legal_name']) ?> (&ldquo;we&rdquo;, &ldquo;us&rdquo;) is the controller of the personal information collected through this website. Company number: <?= ph('company_number') ?>. Registered office: <?= ph('registered_office') ?>. Contact: <?= contact_link('email') ?>.</p>

        <h2>What we collect</h2>
        <p>When you request a quote we collect the details you type into the form: your name, email address, phone number (optional), postcode or town, the service and property type you are interested in, your message, and any photos or drawings you choose to attach.</p>

        <h2>Why we use it and our lawful basis</h2>
        <p>We use these details to respond to your enquiry and to take steps, at your request, before entering into a contract (a quotation). We also have a legitimate interest in running and protecting our website and business.</p>

        <h2>How the form is processed and who we share it with</h2>
        <p>The form is processed on our own website server; no third-party form service is used. Your enquiry is emailed to D-HOMES, and attachments are not stored on the website. The organisations that handle the data on our behalf are our website hosting provider <span data-placeholder="legal">[Hosting provider TBC]</span> and, if an external mail service sends the emails, our email provider <span data-placeholder="legal">[Email provider TBC]</span> <span data-placeholder="legal">[confirm server locations / transfer safeguards TBC]</span>. This website loads fonts from Google Fonts, which means your browser contacts Google&rsquo;s servers when a page loads.</p>

        <h2>Spam protection</h2>
        <p>To limit repeat submissions, a one-way hashed form of your IP address is kept for up to 24 hours. IP addresses are not included in enquiry emails.</p>

        <h2>How long we keep it</h2>
        <p><span data-placeholder="legal">[Retention period TBC]</span></p>

        <h2>Your rights</h2>
        <p>You have the right to ask for access to your personal information, to have it corrected or erased, to restrict or object to our use of it, and to receive a copy in a portable format. To exercise these rights, contact us using the details above.</p>

        <h2>Complaints</h2>
        <p>If you are unhappy with how we have handled your information, you can complain to the Information Commissioner&rsquo;s Office (<a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a>).</p>

        <h2>Cookies</h2>
        <p>This site does not set non-essential cookies. The quote page sets one strictly necessary session cookie, used only to protect the form against misuse; it is deleted when you close your browser. If analytics is added, this policy and a consent banner will be updated.</p>

        <h2>Last updated</h2>
        <p><span data-placeholder="legal">[Date TBC]</span></p>

      </div>
    </section>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
