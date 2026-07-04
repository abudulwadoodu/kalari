<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'gallery';
$page_title       = 'Gallery';
$page_description = 'Browse photos of our Kalaripayattu and Marma Therapy academy — training sessions, weapons practice, healing treatments, events, and more.';
$canonical_path    = '/gallery.php';

$gallery_items = load_json_data('gallery.json');
$categories = array_values(array_unique(array_column($gallery_items, 'category')));

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Gallery</span>
        <h1>Moments From the Kalari</h1>
        <p class="lead">A glimpse into daily training, ceremonies, and the spirit of our academy.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="gallery-filters reveal">
        <button type="button" class="btn active" data-filter="all">All</button>
        <?php foreach ($categories as $cat): ?>
        <button type="button" class="btn" data-filter="<?= h($cat) ?>"><?= h($cat) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="row g-3">
        <?php foreach ($gallery_items as $item): ?>
        <div class="col-6 col-md-4 col-lg-3 gallery-col reveal">
          <a href="<?= BASE_URL . h($item['src']) ?>" class="gallery-item" data-category="<?= h($item['category']) ?>" data-caption="<?= h($item['alt']) ?>">
            <img src="<?= BASE_URL . h($item['thumb']) ?>" alt="<?= h($item['alt']) ?>" loading="lazy" width="400" height="300">
            <span class="gallery-overlay"><span><?= h($item['category']) ?></span></span>
          </a>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Want to Be Part of the Story?</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Join Bogar Veera Marma Kalari and start your own Kalaripayattu or Marma Therapy journey.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-5">Book a Trial Class</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
