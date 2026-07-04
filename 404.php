<?php
require_once __DIR__ . '/includes/config.php';

http_response_code(404);

$page_slug        = '404';
$page_title       = 'Page Not Found';
$page_description = 'The page you are looking for could not be found.';
$canonical_path    = '/404.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="error-page">
    <div class="container">
      <span class="error-code">404</span>
      <h1 class="mt-3">Page Not Found</h1>
      <p class="text-muted mb-4">The page you're looking for may have been moved or no longer exists.</p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-maroon rounded-pill px-4">Back to Home</a>
        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline-dark rounded-pill px-4">Contact Us</a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
