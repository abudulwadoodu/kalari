<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'sitemap';
$page_title       = 'Sitemap';
$page_description = 'Full sitemap of ' . SITE_NAME . ' website pages.';
$canonical_path    = '/sitemap.php';

$pages = [
    'Main' => [
        ['label' => 'Home', 'href' => '/index.php'],
        ['label' => 'About the Academy', 'href' => '/about.php'],
        ['label' => 'About the Gurukkal', 'href' => '/gurukkal.php'],
        ['label' => 'Kalaripayattu History', 'href' => '/history.php'],
        ['label' => 'Programs / Classes', 'href' => '/classes.php'],
        ['label' => 'Marma Therapy', 'href' => '/marma-therapy.php'],
        ['label' => 'Timetable', 'href' => '/timetable.php'],
    ],
    'Community' => [
        ['label' => 'Gallery', 'href' => '/gallery.php'],
        ['label' => 'Events', 'href' => '/events.php'],
        ['label' => 'Blog / Articles', 'href' => '/blog.php'],
        ['label' => 'Testimonials', 'href' => '/testimonials.php'],
        ['label' => 'FAQ', 'href' => '/faq.php'],
        ['label' => 'Contact', 'href' => '/contact.php'],
    ],
    'Legal' => [
        ['label' => 'Privacy Policy', 'href' => '/privacy.php'],
        ['label' => 'Terms & Conditions', 'href' => '/terms.php'],
    ],
];

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <section class="bg-white">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">Site Map</span>
        <h1>Sitemap</h1>
        <div class="motif-divider"></div>
        <p>A full overview of every page on our website.</p>
      </div>
      <div class="row g-4 reveal">
        <?php foreach ($pages as $group => $links): ?>
        <div class="col-md-4">
          <h2 class="h5" style="color:var(--color-maroon)"><?= h($group) ?></h2>
          <ul class="list-unstyled">
            <?php foreach ($links as $link): ?>
            <li class="mb-2"><a href="<?= BASE_URL . h($link['href']) ?>"><i class="fa-solid fa-chevron-right small me-2"></i><?= h($link['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endforeach; ?>
      </div>
      <p class="text-muted small mt-4">Looking for the machine-readable version? See <a href="<?= BASE_URL ?>/sitemap.xml">sitemap.xml</a>.</p>
    </div>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
