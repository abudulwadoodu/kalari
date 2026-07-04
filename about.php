<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'about';
$page_title       = 'About the Academy';
$page_description = 'Learn about Bogar Veera Marma Kalari, our Kalaripayattu and Marma Therapy academy in Paravila, Thiruvananthapuram — our mission, values, and the traditional Kalari where we train and heal.';
$canonical_path    = '/about.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:50vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">About Us</span>
        <h1>The Academy</h1>
        <p class="lead">Bogar Veera Marma Kalari is a traditional Kalari devoted to preserving and teaching authentic Kalaripayattu and Marma Therapy in Paravila, Thiruvananthapuram.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6 reveal">
          <img src="<?= BASE_URL ?>/assets/images/academy-building.svg" class="rounded-4 shadow" alt="The traditional Kalari training hall" loading="lazy" width="640" height="480">
        </div>
        <div class="col-lg-6 reveal">
          <span class="eyebrow d-block mb-2" style="color:var(--color-maroon);font-family:var(--font-heading);letter-spacing:.15em;text-transform:uppercase;font-size:.8rem;">Our Story</span>
          <h2>Rooted in Tradition, Built for Today</h2>
          <p class="text-muted">Founded over two decades ago, Bogar Veera Marma Kalari was built as a traditional Kalari &mdash; a sunken, sacred training pit &mdash; following the exact specifications passed down through generations of Kerala's martial arts masters. What began as a small local gathering of students has grown into one of Thiruvananthapuram's most respected institutions for both Kalaripayattu and Marma Therapy, while never losing sight of the discipline, humility, and reverence these arts demand.</p>
          <p class="text-muted">Today, we welcome students and patients of all ages and backgrounds &mdash; from curious beginners to dedicated practitioners preparing for advanced weapons training, and from first-time visitors to those seeking traditional Marma healing &mdash; all guided within the same traditional framework that has shaped Kalaripayattu and Marma Therapy for centuries.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">What Guides Us</span>
        <h2>Our Mission &amp; Values</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row g-4">
        <div class="col-md-4 reveal">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-om"></i></div>
              <h3 class="h5">Tradition</h3>
              <p class="text-muted mb-0">Preserving Kalaripayattu and Marma Therapy exactly as they were taught to us, with reverence for their spiritual and cultural roots.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-users"></i></div>
              <h3 class="h5">Community</h3>
              <p class="text-muted mb-0">Building a supportive Kalari family where every student, regardless of age or ability, feels welcome.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4 reveal">
          <div class="card info-card">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-heart-pulse"></i></div>
              <h3 class="h5">Wellbeing</h3>
              <p class="text-muted mb-0">Treating the body and mind together, combining physical training with traditional Marma Therapy and mindfulness.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Come See Our Kalari in Person</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Visit us in Paravila for a free trial class or a Marma Therapy session, and experience the tradition firsthand.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-5">Book a Trial Class</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
