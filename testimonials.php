<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'testimonials';
$page_title       = 'Testimonials';
$page_description = 'Read what our students, patients, and parents say about training Kalaripayattu and Marma Therapy at Bogar Veera Marma Kalari in Paravila, Thiruvananthapuram.';
$canonical_path    = '/testimonials.php';

$testimonials = load_json_data('testimonials.json');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Testimonials</span>
        <h1>Stories From Our Students</h1>
        <p class="lead">Hear from the people who have trained, healed, and found their community here.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row g-4">
        <?php foreach ($testimonials as $t): ?>
        <div class="col-md-6 reveal">
          <div class="testimonial-card">
            <i class="fa-solid fa-quote-left quote-icon"></i>
            <div class="stars mt-2" aria-label="<?= h($t['rating']) ?> out of 5 stars">
              <?php for ($i = 1; $i <= 5; $i++): ?>
                <i class="<?= $i <= $t['rating'] ? 'fa-solid' : 'fa-regular' ?> fa-star" aria-hidden="true"></i>
              <?php endfor; ?>
            </div>
            <p class="mt-3">&ldquo;<?= h($t['quote']) ?>&rdquo;</p>
            <div class="d-flex align-items-center gap-3 mt-4">
              <img src="<?= BASE_URL . h($t['photo']) ?>" alt="<?= h($t['name']) ?>" class="testimonial-avatar" loading="lazy">
              <div>
                <strong class="d-block"><?= h($t['name']) ?></strong>
                <span class="small text-muted"><?= h($t['role']) ?></span>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="bg-cream text-center">
    <div class="container reveal">
      <h2>Ready to Write Your Own Story?</h2>
      <p class="text-muted mb-4">Join Bogar Veera Marma Kalari and begin your Kalaripayattu or Marma Therapy journey today.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-maroon btn-lg rounded-pill px-5">Book a Trial Class</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
