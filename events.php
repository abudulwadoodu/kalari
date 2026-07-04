<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'events';
$page_title       = 'Events';
$page_description = 'Upcoming and past events at Bogar Veera Marma Kalari in Paravila, Thiruvananthapuram — Kalaripayattu demonstrations, Marma Therapy workshops, and ceremonies.';
$canonical_path    = '/events.php';

$events = load_json_data('events.json');
$upcoming = array_filter($events, fn($e) => $e['status'] === 'upcoming');
$past = array_filter($events, fn($e) => $e['status'] === 'past');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Events</span>
        <h1>Academy Events</h1>
        <p class="lead">Demonstrations, workshops, and ceremonies from our Kalari community.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">Don't Miss Out</span>
        <h2>Upcoming Events</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4">
        <?php foreach ($upcoming as $event): $d = new DateTime($event['date']); ?>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="card event-card">
            <img src="<?= BASE_URL . h($event['image']) ?>" class="card-img-top" alt="<?= h($event['title']) ?>" loading="lazy">
            <div class="card-body">
              <span class="badge badge-status-upcoming mb-2">Upcoming</span>
              <span class="event-date mb-3">
                <span class="day"><?= h($d->format('d')) ?></span>
                <span class="month"><?= h($d->format('M')) ?></span>
              </span>
              <h2 class="card-title h5"><?= h($event['title']) ?></h2>
              <p class="card-text text-muted small"><?= h($event['excerpt']) ?></p>
              <p class="small mb-1"><i class="fa-solid fa-clock" style="color:var(--color-maroon)"></i> <?= h($event['time']) ?></p>
              <p class="small mb-0"><i class="fa-solid fa-location-dot" style="color:var(--color-maroon)"></i> <?= h($event['location']) ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php if (!empty($past)): ?>
  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">Looking Back</span>
        <h2>Past Events</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4">
        <?php foreach ($past as $event): $d = new DateTime($event['date']); ?>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="card event-card">
            <img src="<?= BASE_URL . h($event['image']) ?>" class="card-img-top" alt="<?= h($event['title']) ?>" loading="lazy" style="filter:grayscale(0.3);">
            <div class="card-body">
              <span class="badge badge-status-past mb-2">Past</span>
              <span class="event-date mb-3">
                <span class="day"><?= h($d->format('d')) ?></span>
                <span class="month"><?= h($d->format('M')) ?></span>
              </span>
              <h2 class="card-title h5"><?= h($event['title']) ?></h2>
              <p class="card-text text-muted small"><?= h($event['excerpt']) ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Stay Updated on Future Events</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Subscribe to our newsletter or follow us on social media.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-5">Get in Touch</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
