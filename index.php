<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'index';
$page_title       = '';
$page_description = SITE_DESCRIPTION;
$canonical_path    = '/index.php';

$gallery_items = array_slice(load_json_data('gallery.json'), 0, 6);

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <!-- Hero -->
  <section class="home-hero">
    <div class="home-hero-grid">
      <div class="home-hero-photo-zone">
        <img src="<?= BASE_URL ?>/assets/images/gurukkal-portrait.jpg" alt="Portrait of Gurukkal Raghavan Nair, founder of Bogar Veera Marma Kalari" loading="eager" fetchpriority="high" width="952" height="960">
      </div>
      <div class="home-hero-content">
        <span class="home-hero-eyebrow">Bogar Veera Marma Kalari &middot; Paravila, Trivandrum, Kerala</span>
        <h1 class="home-hero-title">
          Discipline<br>
          Strength<br>
          Healing<br>
          <span class="accent">Tradition</span>
        </h1>
        <p class="home-hero-lead">A traditional Kalari where authentic Kalaripayattu training and time-honoured Marma healing are taught under one roof, guided by a Gurukkal devoted to preserving both arts.</p>
        <div class="home-hero-actions">
          <a href="<?= BASE_URL ?>/classes.php" class="btn btn-maroon btn-lg rounded-pill px-4">Join Kalari</a>
          <a href="<?= BASE_URL ?>/marma-therapy.php" class="btn btn-outline-cream btn-lg rounded-pill px-4">Book Marma Therapy</a>
        </div>
      </div>
    </div>
    <a href="#highlights" class="hero-scroll-cue-dark" aria-label="Scroll down">
      <i class="fa-solid fa-chevron-down fa-lg"></i>
    </a>
  </section>

  <!-- Academy Highlights -->
  <section id="highlights" class="bg-ink">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-6 col-lg-3 reveal">
          <div class="highlight-item text-center">
            <div class="highlight-icon"><i class="fa-solid fa-scroll" aria-hidden="true"></i></div>
            <h3 class="highlight-title">Traditional Lineage</h3>
            <p class="highlight-text">Rooted in authentic Kalari tradition, passed down through generations.</p>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="highlight-item text-center">
            <div class="highlight-icon"><i class="fa-solid fa-medal" aria-hidden="true"></i></div>
            <h3 class="highlight-title">Experienced Gurukkal</h3>
            <p class="highlight-text">25+ years of dedicated practice and teaching.</p>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="highlight-item text-center">
            <div class="highlight-icon"><i class="fa-solid fa-hands-holding-circle" aria-hidden="true"></i></div>
            <h3 class="highlight-title">Holistic Approach</h3>
            <p class="highlight-text">Kalari training and Marma healing under one roof.</p>
          </div>
        </div>
        <div class="col-6 col-lg-3 reveal">
          <div class="highlight-item text-center">
            <div class="highlight-icon"><i class="fa-solid fa-user-check" aria-hidden="true"></i></div>
            <h3 class="highlight-title">Personal Attention</h3>
            <p class="highlight-text">Small batches with individual care for every student.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Our Paths -->
  <section class="bg-ink">
    <div class="container">
      <div class="section-title section-title-dark reveal">
        <span class="eyebrow">Our Paths</span>
        <h2>Two Traditions, One Roof</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4">
        <div class="col-md-6 reveal">
          <a href="<?= BASE_URL ?>/classes.php" class="path-card">
            <img src="<?= BASE_URL ?>/assets/images/gallery/1673889147487.jpg" alt="Gurukkal demonstrating a Kalaripayattu stance with sword and shield" loading="lazy" width="1600" height="1454">
            <div class="path-card-overlay">
              <span class="path-card-eyebrow">Kalaripayattu</span>
              <h3>Martial Arts Training</h3>
              <p>Ancient martial art to empower your body and mind.</p>
              <ul class="path-card-list">
                <li>Kids Training</li>
                <li>Adults Training</li>
                <li>Women&rsquo;s Self Defense</li>
                <li>Advanced Weapons Training</li>
              </ul>
              <span class="path-card-cta">Explore Kalari <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </div>
          </a>
        </div>
        <div class="col-md-6 reveal">
          <a href="<?= BASE_URL ?>/marma-therapy.php" class="path-card">
            <img src="<?= BASE_URL ?>/assets/images/gallery/1673889147504.jpg" alt="Close portrait of the Gurukkal, practitioner of traditional Marma therapy" loading="lazy" width="952" height="960">
            <div class="path-card-overlay">
              <span class="path-card-eyebrow">Marma Chikitsa</span>
              <h3>Marma Therapy</h3>
              <p>Traditional healing for pain relief, recovery, and wellness.</p>
              <ul class="path-card-list">
                <li>Pain Management</li>
                <li>Injury Recovery</li>
                <li>Stress Relief</li>
                <li>Wellness Therapy</li>
              </ul>
              <span class="path-card-cta">Explore Marma <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Meet the Gurukkal -->
  <section class="bg-charcoal">
    <div class="container">
      <div class="row align-items-center gy-5">
        <div class="col-lg-5 reveal">
          <div class="gurukkal-portrait-frame">
            <img src="<?= BASE_URL ?>/assets/images/gurukkal-portrait.jpg" alt="Portrait of Gurukkal Raghavan Nair, founder of Bogar Veera Marma Kalari" loading="lazy" width="952" height="960">
          </div>
        </div>
        <div class="col-lg-7 reveal">
          <span class="eyebrow d-block mb-2" style="color:var(--color-gold-light);font-family:var(--font-heading);letter-spacing:.15em;text-transform:uppercase;font-size:.85rem;">Meet the Gurukkal</span>
          <h2 class="text-cream">Gurukkal Raghavan Nair</h2>
          <p class="text-on-dark">Gurukkal Raghavan Nair began training in Kalaripayattu at the age of seven, under the guidance of his own father and grandfather &mdash; both respected Gurukkals in their village Kalari. Over four decades, he has trained under several revered masters across Kerala, mastering Meithari, Kolthari, Angathari, Verumkai, and the ancient healing art of Marma Therapy.</p>
          <p class="text-on-dark">He founded Bogar Veera Marma Kalari with a singular vision: to teach both traditions not as performance art or fitness trends, but as the complete, disciplined practices they have always been.</p>
          <ul class="gurukkal-facts list-unstyled">
            <li><i class="fa-solid fa-medal" aria-hidden="true"></i> 40+ years of Kalaripayattu practice</li>
            <li><i class="fa-solid fa-hand-holding-medical" aria-hidden="true"></i> Certified Marma Therapy practitioner</li>
            <li><i class="fa-solid fa-people-group" aria-hidden="true"></i> Trained 500+ students across three decades</li>
          </ul>
          <a href="<?= BASE_URL ?>/gurukkal.php" class="btn btn-gold rounded-pill px-4 mt-2">Read More</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Gallery Preview -->
  <?php if (!empty($gallery_items)): ?>
  <section class="bg-ink">
    <div class="container">
      <div class="section-title section-title-dark reveal">
        <span class="eyebrow">Gallery Preview</span>
        <h2>Glimpses From the Kalari</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-3">
        <?php foreach ($gallery_items as $item): ?>
        <div class="col-6 col-md-4 gallery-col">
          <a href="<?= BASE_URL . h($item['src']) ?>" class="gallery-item" data-caption="<?= h($item['alt']) ?>">
            <img src="<?= BASE_URL . h($item['thumb']) ?>" alt="<?= h($item['alt']) ?>" loading="lazy" width="400" height="300">
          </a>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-5">
        <a href="<?= BASE_URL ?>/gallery.php" class="btn btn-maroon rounded-pill px-4">View Gallery</a>
      </div>
    </div>
  </section>
  <?php endif; ?>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
