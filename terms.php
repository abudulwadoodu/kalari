<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'terms';
$page_title       = 'Terms & Conditions';
$page_description = 'Terms and conditions for using ' . SITE_NAME . ' website and services.';
$canonical_path    = '/terms.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="bg-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9 legal-content reveal">
          <h1>Terms &amp; Conditions</h1>
          <p class="text-muted">Last updated: <?= h(date('d F Y')) ?></p>

          <p>By accessing and using this website, you agree to be bound by the following terms and conditions. Please read them carefully.</p>

          <h2>Use of This Website</h2>
          <p>This website is provided for informational purposes about <?= h(SITE_NAME) ?> and its programs. You agree to use it only for lawful purposes and in a manner that does not infringe the rights of others.</p>

          <h2>Enrollment &amp; Classes</h2>
          <p>Enquiries and trial class bookings made through this website do not guarantee enrollment. Final enrollment is subject to availability and confirmation by the academy. Class schedules, fees, and programs are subject to change at the academy's discretion.</p>

          <h2>Health &amp; Safety</h2>
          <p>Kalaripayattu is a physical martial art. Students participate in training at their own risk and are encouraged to disclose any medical conditions to instructors prior to training. The academy is not liable for injuries resulting from failure to disclose relevant health information or from not following instructor guidance.</p>

          <h2>Intellectual Property</h2>
          <p>All content on this website, including text, images, and logos, is the property of <?= h(SITE_NAME) ?> unless otherwise noted, and may not be reproduced without written permission.</p>

          <h2>Third-Party Links</h2>
          <p>This website may contain links to third-party sites (such as social media or map services). We are not responsible for the content or privacy practices of these external sites.</p>

          <h2>Changes to These Terms</h2>
          <p>We may update these Terms &amp; Conditions from time to time. Continued use of the website after changes constitutes acceptance of the updated terms.</p>

          <h2>Contact Us</h2>
          <p>Questions about these terms can be directed to <a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a>.</p>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
