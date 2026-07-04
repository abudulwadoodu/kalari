<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'marma';
$page_title       = 'Marma Therapy';
$page_description = 'Discover Marma Therapy, the traditional Kalari healing practice offered at Bogar Veera Marma Kalari in Paravila, Thiruvananthapuram.';
$canonical_path    = '/marma-therapy.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:50vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Traditional Healing</span>
        <h1>Marma Therapy</h1>
        <p class="lead">The traditional healing art of the Kalari tradition, practiced at Bogar Veera Marma Kalari alongside our Kalaripayattu training.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-9 reveal">
          <p class="text-muted fs-5">Marma Therapy is the traditional system of healing that has long accompanied Kalaripayattu training in Kerala. "Marma" refers to specific vital points on the body identified by traditional Kalari masters, treated through therapy passed down across generations. For centuries, Gurukkals have studied these points as part of their martial training, since the same knowledge used to defend the body was also used to help it recover and heal.</p>
          <p class="text-muted">At Bogar Veera Marma Kalari, Marma Therapy is offered as a traditional therapy rooted in this Kalari lineage &mdash; passed down through generations, and practiced with the same discipline and care given to our martial arts instruction.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream">
    <div class="container">
      <div class="section-title reveal">
        <span class="eyebrow">Our Approach</span>
        <h2>What to Expect</h2>
        <div class="motif-divider"></div>
        <p>Every session is conducted respectfully, traditionally, and at a pace suited to the individual.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-hands-holding-circle"></i></div>
              <h3 class="h5">Traditional Technique</h3>
              <p class="text-muted mb-0 small">Sessions follow techniques passed down through our Gurukkal's lineage, rooted in the traditional Kalari system.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-user-check"></i></div>
              <h3 class="h5">Personal Consultation</h3>
              <p class="text-muted mb-0 small">Every visitor is spoken with first, so the session can be suited to their own body and needs.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-spa"></i></div>
              <h3 class="h5">Holistic Wellness</h3>
              <p class="text-muted mb-0 small">Used traditionally to support flexibility, recovery, and general wellbeing alongside Kalaripayattu practice.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 reveal">
          <div class="card info-card h-100">
            <div class="card-body text-center">
              <div class="program-icon mx-auto"><i class="fa-solid fa-calendar-check"></i></div>
              <h3 class="h5">By Appointment</h3>
              <p class="text-muted mb-0 small">Sessions are offered by appointment so we can give every visitor our full attention and care.</p>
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
          <h2>A Complementary Tradition</h2>
          <p class="text-muted">Marma Therapy is offered as a traditional wellness practice rooted in the Kalari heritage of Kerala. It is not a substitute for medical diagnosis or treatment, and we encourage anyone with a specific health condition to consult a qualified medical professional. Our aim is to share this tradition respectfully and responsibly, as it has been passed down through generations of Gurukkals.</p>
          <p class="text-muted">To learn more or discuss whether a session is right for you, please get in touch with us directly &mdash; our team is happy to answer questions before you book.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-brown text-center">
    <div class="container reveal">
      <h2 class="text-white">Experience Traditional Marma Therapy</h2>
      <p class="mb-4" style="color:rgba(250,243,231,0.85)">Visit Bogar Veera Marma Kalari in Paravila to learn more or book a session.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-gold btn-lg rounded-pill px-5">Contact Us</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
