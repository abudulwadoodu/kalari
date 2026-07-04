<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'index';
$page_title       = '';
$page_description = SITE_DESCRIPTION;
$canonical_path    = '/index.php';

$testimonials = array_slice(load_json_data('testimonials.json'), 0, 3);
$gallery_items = array_slice(load_json_data('gallery.json'), 0, 5);

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Paravila, Thiruvananthapuram, Kerala</span>
        <h1>Kalaripayattu Training &amp; Traditional <span style="color:var(--color-gold-light)">Marma Therapy</span></h1>
        <p class="lead">Bogar Veera Marma Kalari is a traditional Kalari in Paravila, offering authentic martial arts instruction and traditional Marma healing under one roof.</p>
        <div class="hero-actions">
          <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-4">Book a Trial Class</a>
        </div>
      </div>
    </div>
    <a href="#about" class="hero-scroll-cue" aria-label="Scroll down">
      <i class="fa-solid fa-chevron-down fa-lg"></i>
    </a>
  </section>

  <!-- About -->
  <section id="about" class="bg-white">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6 reveal">
          <img src="<?= BASE_URL ?>/assets/images/intro-training.svg" class="rounded-4 shadow" alt="Students training in the traditional Kalari pit" loading="lazy" width="640" height="480">
        </div>
        <div class="col-lg-6 reveal">
          <span class="eyebrow d-block mb-2" style="color:var(--color-maroon);font-family:var(--font-heading);letter-spacing:.15em;text-transform:uppercase;font-size:.8rem;">About Us</span>
          <h2>A Living Tradition</h2>
          <p class="text-muted">For generations, Kalaripayattu has been practiced alongside Marma Therapy, its traditional healing counterpart. Bogar Veera Marma Kalari carries this dual tradition forward in Paravila, Thiruvananthapuram &mdash; offering authentic training and traditional healing, guided by a Gurukkal and welcoming to students of every age and background.</p>
          <a href="<?= BASE_URL ?>/about.php" class="btn btn-maroon rounded-pill px-4 mt-2">Read Our Story</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">What We Offer</span>
        <h2>Our Services</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-md-5 reveal">
          <div class="card program-card h-100">
            <div class="card-body">
              <div class="program-icon"><i class="fa-solid fa-hand-fist" aria-hidden="true"></i></div>
              <h3 class="card-title">Kalaripayattu Training</h3>
              <p class="card-text text-muted">Structured, progressive martial arts instruction for kids, adults, and women &mdash; from foundational conditioning to advanced weapons training, led by a traditional Gurukkal.</p>
              <a href="<?= BASE_URL ?>/classes.php" class="fw-semibold" style="color:var(--color-maroon)">View Programs <i class="fa-solid fa-arrow-right small"></i></a>
            </div>
          </div>
        </div>
        <div class="col-md-5 reveal">
          <div class="card program-card h-100">
            <div class="card-body">
              <div class="program-icon"><i class="fa-solid fa-hands-holding-circle" aria-hidden="true"></i></div>
              <h3 class="card-title">Marma Therapy</h3>
              <p class="card-text text-muted">Traditional Kalari healing treatments, passed down through generations, offered by appointment to support recovery, flexibility, and general wellbeing.</p>
              <a href="<?= BASE_URL ?>/marma-therapy.php" class="fw-semibold" style="color:var(--color-maroon)">Learn More <i class="fa-solid fa-arrow-right small"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Us -->
  <section class="bg-white">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">Why Choose Us</span>
        <h2>Two Traditions, One Roof</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4">
        <div class="col-md-4 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-hand-fist"></i></div>
              <h3 class="h5">Expert Instruction</h3>
              <p class="text-muted mb-0">Structured training led by a traditional Gurukkal for every age and skill level.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-hands-holding-circle"></i></div>
              <h3 class="h5">Traditional Healing</h3>
              <p class="text-muted mb-0">Marma Therapy treatments practiced exactly as they were taught to us.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-om"></i></div>
              <h3 class="h5">Authentic Lineage</h3>
              <p class="text-muted mb-0">Rooted in Paravila, preserving both disciplines with reverence for tradition.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Meet the Gurukkal -->
  <section class="bg-cream">
    <div class="container">
      <div class="row align-items-center gy-4 flex-lg-row-reverse">
        <div class="col-lg-5 reveal">
          <img src="<?= BASE_URL ?>/assets/images/gurukkal-portrait.jpg" class="rounded-4 shadow" alt="Portrait of the academy's Gurukkal" loading="lazy" width="520" height="600">
        </div>
        <div class="col-lg-7 reveal">
          <span class="eyebrow d-block mb-2" style="color:var(--color-maroon);font-family:var(--font-heading);letter-spacing:.15em;text-transform:uppercase;font-size:.8rem;">Meet Our Gurukkal</span>
          <h2>Guided by Decades of Mastery</h2>
          <p class="text-muted">Our Gurukkal has devoted a lifetime to preserving the purity of Kalaripayattu and Marma Therapy, training under revered masters before founding this academy to pass on both traditions to the next generation.</p>
          <a href="<?= BASE_URL ?>/gurukkal.php" class="btn btn-maroon rounded-pill px-4 mt-2">Read the Gurukkal's Story</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery Preview -->
  <?php if (!empty($gallery_items)): ?>
  <section class="bg-white">
    <div class="container">
      <div class="section-title">
        <span class="eyebrow">Glimpses</span>
        <h2>From the Kalari</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-3">
        <?php foreach ($gallery_items as $item): ?>
        <div class="col-6 col-md-4 col-lg gallery-col">
          <a href="<?= BASE_URL . h($item['src']) ?>" class="gallery-item" data-caption="<?= h($item['alt']) ?>">
            <img src="<?= BASE_URL . h($item['thumb']) ?>" alt="<?= h($item['alt']) ?>" loading="eager" fetchpriority="high" width="400" height="300">
          </a>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-4">
        <a href="<?= BASE_URL ?>/gallery.php" class="btn btn-maroon rounded-pill px-4">View Full Gallery</a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Testimonials -->
  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">Testimonials</span>
        <h2>What Our Students Say</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4">
        <?php foreach ($testimonials as $t): ?>
        <div class="col-md-4 reveal">
          <div class="testimonial-card">
            <i class="fa-solid fa-quote-left quote-icon"></i>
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

  <!-- Contact -->
  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Get in Touch</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)"><?= h(CONTACT_ADDRESS) ?> &nbsp;&bull;&nbsp; <?= h(CONTACT_PHONE) ?></p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-5">Book a Trial Class</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
