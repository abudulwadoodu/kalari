<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'gurukkal';
$page_title       = 'About the Gurukkal';
$page_description = 'Meet the Gurukkal leading our Kalaripayattu academy — decades of training, lineage, and dedication to the art.';
$canonical_path    = '/gurukkal.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:50vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Our Teacher</span>
        <h1>The Gurukkal</h1>
        <p class="lead">A lifetime dedicated to the mastery and preservation of Kalaripayattu.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-5 reveal">
          <img src="<?= BASE_URL ?>/assets/images/gurukkal-portrait.svg" class="rounded-4 shadow" alt="Portrait of Gurukkal Raghavan Nair" loading="lazy" width="520" height="640">
        </div>
        <div class="col-lg-7 reveal">
          <span class="eyebrow d-block mb-2" style="color:var(--color-maroon);font-family:var(--font-heading);letter-spacing:.15em;text-transform:uppercase;font-size:.8rem;">Gurukkal Raghavan Nair</span>
          <h2>Fourth-Generation Master of Kalaripayattu</h2>
          <p class="text-muted">Gurukkal Raghavan Nair began training in Kalaripayattu at the age of seven, under the guidance of his own father and grandfather &mdash; both respected Gurukkals in their village Kalari. Over four decades, he has trained under several revered masters across Kerala, mastering Meithari, Kolthari, Angathari, Verumkai, and the ancient healing art of Marma Therapy.</p>
          <p class="text-muted">He founded Bogar Veera Marma Kalari with a singular vision: to teach Kalaripayattu and Marma Therapy not as performance art or fitness trends, but as the complete, disciplined traditions they have always been &mdash; open to sincere students and patients of every background.</p>
          <ul class="list-unstyled mt-4">
            <li class="mb-2"><i class="fa-solid fa-medal" style="color:var(--color-maroon)"></i>&nbsp; 40+ years of Kalaripayattu practice</li>
            <li class="mb-2"><i class="fa-solid fa-medal" style="color:var(--color-maroon)"></i>&nbsp; Certified Marma Therapy practitioner</li>
            <li class="mb-2"><i class="fa-solid fa-medal" style="color:var(--color-maroon)"></i>&nbsp; Trained 500+ students across three decades</li>
            <li class="mb-2"><i class="fa-solid fa-medal" style="color:var(--color-maroon)"></i>&nbsp; Recognised by the Kerala Kalaripayattu Association</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">In His Words</span>
        <h2>A Message to Students</h2>
        <div class="motif-divider"></div>
      </div>
      <div class="row justify-content-center reveal">
        <div class="col-lg-8 text-center">
          <i class="fa-solid fa-quote-left quote-icon" style="color:var(--color-gold);font-size:2rem;"></i>
          <p class="fs-5 fst-italic text-muted mt-3">"Kalaripayattu is not merely about combat &mdash; it is about discipline, respect, and understanding one's own body and mind. I welcome every student who comes with sincerity, regardless of age or experience, to learn this sacred art as it was taught to me."</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Learn Directly From the Gurukkal</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Join Bogar Veera Marma Kalari and begin your training or healing under authentic, traditional guidance.</p>
      <a href="<?= BASE_URL ?>/classes.php" class="btn btn-gold btn-lg rounded-pill px-5">Explore Our Programs</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
