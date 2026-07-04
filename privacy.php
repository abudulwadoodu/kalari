<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'privacy';
$page_title       = 'Privacy Policy';
$page_description = 'Privacy policy for ' . SITE_NAME . '.';
$canonical_path    = '/privacy.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="bg-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9 legal-content reveal">
          <h1>Privacy Policy</h1>
          <p class="text-muted">Last updated: <?= h(date('d F Y')) ?></p>

          <p>This Privacy Policy explains how <?= h(SITE_NAME) ?> ("we", "us", "our") collects, uses, and protects information you provide when using this website.</p>

          <h2>Information We Collect</h2>
          <ul>
            <li>Contact details you submit through our contact or enquiry forms (name, phone number, email address, message content).</li>
            <li>Newsletter subscription email addresses, if you choose to subscribe.</li>
            <li>Basic technical data such as browser type and pages visited, collected automatically for site functionality.</li>
          </ul>

          <h2>How We Use Your Information</h2>
          <ul>
            <li>To respond to enquiries and requests for trial classes or enrollment.</li>
            <li>To send newsletter updates, only if you have subscribed.</li>
            <li>To improve our website and services.</li>
          </ul>

          <h2>Data Sharing</h2>
          <p>We do not sell or rent your personal information to third parties. Information is only shared where required by law or with service providers strictly necessary to operate this website (e.g. email delivery).</p>

          <h2>Data Retention</h2>
          <p>We retain contact form submissions and newsletter subscriptions only as long as necessary to respond to your enquiry or for as long as you remain subscribed.</p>

          <h2>Your Rights</h2>
          <p>You may request access to, correction of, or deletion of your personal data at any time by contacting us at <a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a>.</p>

          <h2>Cookies</h2>
          <p>This website may use minimal cookies necessary for basic functionality. We do not use third-party tracking or advertising cookies.</p>

          <h2>Contact Us</h2>
          <p>If you have questions about this Privacy Policy, please contact us at <a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a> or <?= h(CONTACT_PHONE) ?>.</p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
