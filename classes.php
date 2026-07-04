<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'classes';
$page_title       = 'Programs & Classes';
$page_description = 'Explore our Kalaripayattu training programs and traditional Marma Therapy healing sessions — for kids, adults, women\'s self-defense, and weapons training.';
$canonical_path    = '/classes.php';

$programs = load_json_data('programs.json');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:50vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Programs</span>
        <h1>Find Your Training Path</h1>
        <p class="lead">Structured Kalaripayattu programs for every age and skill level, plus traditional Marma Therapy healing sessions, all taught with authentic tradition.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row g-4">
        <?php foreach ($programs as $program): ?>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="card program-card">
            <div class="card-body">
              <div class="program-icon"><i class="fa-solid <?= h($program['icon']) ?>" aria-hidden="true"></i></div>
              <h2 class="card-title h5"><?= h($program['title']) ?></h2>
              <p class="card-text text-muted"><?= h($program['description']) ?></p>
              <div class="program-meta">
                <span><i class="fa-regular fa-clock"></i> <?= h($program['duration']) ?></span>
                <span><i class="fa-solid fa-signal"></i> <?= h($program['level']) ?></span>
              </div>
              <p class="small text-muted mt-3 mb-0"><i class="fa-regular fa-calendar"></i> <?= h($program['schedule']) ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <p class="text-center text-muted mt-4 reveal">Want to learn more about our traditional healing treatments? Visit our <a href="<?= BASE_URL ?>/marma-therapy.php">Marma Therapy page</a>.</p>
    </div>
  </section>

  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">How It Works</span>
        <h2>Your Journey to Enrollment</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4 text-center">
        <div class="col-md-3 reveal">
          <div class="program-icon mx-auto"><i class="fa-solid fa-comments"></i></div>
          <h3 class="h6">1. Enquire</h3>
          <p class="text-muted small">Reach out via our contact form, phone, or WhatsApp.</p>
        </div>
        <div class="col-md-3 reveal">
          <div class="program-icon mx-auto"><i class="fa-solid fa-person-walking"></i></div>
          <h3 class="h6">2. Visit &amp; Trial</h3>
          <p class="text-muted small">Attend a free trial class and meet the Gurukkal.</p>
        </div>
        <div class="col-md-3 reveal">
          <div class="program-icon mx-auto"><i class="fa-solid fa-clipboard-check"></i></div>
          <h3 class="h6">3. Enroll</h3>
          <p class="text-muted small">Choose your program and complete registration.</p>
        </div>
        <div class="col-md-3 reveal">
          <div class="program-icon mx-auto"><i class="fa-solid fa-hand-fist"></i></div>
          <h3 class="h6">4. Begin Training</h3>
          <p class="text-muted small">Start your journey with structured, progressive classes.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Ready to Start Training or Book a Healing Session?</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Check our weekly timetable, book a free trial class, or enquire about Marma Therapy today.</p>
      <div class="d-flex gap-3 justify-content-center flex-wrap">
        <a href="<?= BASE_URL ?>/timetable.php" class="btn btn-outline-cream btn-lg rounded-pill px-4">View Timetable</a>
        <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-4">Book a Trial Class</a>
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
