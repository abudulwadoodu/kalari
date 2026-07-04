<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'history';
$page_title       = 'Kalaripayattu History';
$page_description = 'Discover the ancient history and origins of Kalaripayattu and Marma Therapy, one of the world\'s oldest martial and healing traditions, born in Kerala.';
$canonical_path    = '/history.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:50vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Heritage</span>
        <h1>The History of Kalaripayattu</h1>
        <p class="lead">One of the world's oldest surviving martial art forms, born from the soil of Kerala.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9 reveal">
          <p class="text-muted fs-5">Kalaripayattu, often called the "mother of all martial arts," traces its origins back over 3,000 years to ancient Kerala. Its name derives from "Kalari," meaning training ground or battlefield, and "Payattu," meaning practice or exercise.</p>
          <img src="<?= BASE_URL ?>/assets/images/history-manuscript.svg" class="rounded-4 shadow my-4 w-100" alt="Ancient depiction of Kalaripayattu training" loading="lazy" width="960" height="540">
          <p class="text-muted">Legend attributes the creation of Kalaripayattu to the sage Parasurama, who is said to have reclaimed the land of Kerala from the sea and established 108 Kalaris across the region to train warriors in the art of combat and self-defense. Over centuries, the practice evolved into a comprehensive system encompassing physical conditioning, weaponry, unarmed combat, and Marma Therapy &mdash; the traditional healing knowledge that grew alongside it.</p>
          <p class="text-muted">During the Sangam period, Kalaripayattu was closely tied to the martial traditions of the Chera, Chola, and Pandya dynasties. Warriors trained rigorously from childhood, and the Kalari itself &mdash; a sunken pit dug into the earth &mdash; was considered a sacred space, blessed and protected by guardian deities.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">The Four Stages</span>
        <h2>The Traditional Training Path</h2>
        <div class="motif-divider"></div>
        <p>Kalaripayattu training traditionally follows four progressive stages, each building upon the last.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto">1</div>
              <h3 class="h5">Meithari</h3>
              <p class="text-muted mb-0 small">Body conditioning through flexibility exercises, jumps, twists, and postures forming the foundation of all training.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto">2</div>
              <h3 class="h5">Kolthari</h3>
              <p class="text-muted mb-0 small">Wooden weapons training, including the long staff (Kettukari) and short sticks, developing timing and coordination.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto">3</div>
              <h3 class="h5">Angathari</h3>
              <p class="text-muted mb-0 small">Metal weapons training with swords, shields, spears, and the iconic flexible Urumi blade.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto">4</div>
              <h3 class="h5">Verumkai</h3>
              <p class="text-muted mb-0 small">Unarmed combat &mdash; the culmination of training, mastering strikes, locks, and Marma point awareness.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row justify-content-center reveal">
        <div class="col-lg-9">
          <h2>A Revival in the Modern Era</h2>
          <p class="text-muted">Kalaripayattu faced decline under colonial-era restrictions, when the practice of martial arts was banned by British authorities in the 18th and 19th centuries. It survived through the quiet dedication of Gurukkals who continued teaching in secret, preserving techniques that might otherwise have been lost forever.</p>
          <p class="text-muted">Since Indian independence, Kalaripayattu has experienced a remarkable revival, gaining recognition both within India and internationally as a unique cultural treasure. Today, it is practiced not only as a martial art and form of physical fitness, but also studied for its influence on Kerala's classical dance and theatre forms, including Kathakali.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Become Part of This Living Tradition</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Train in the same art form passed down for over 3,000 years.</p>
      <a href="<?= BASE_URL ?>/classes.php" class="btn btn-gold btn-lg rounded-pill px-5">Explore Our Programs</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
