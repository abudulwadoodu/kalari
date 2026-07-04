<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'contact';
$page_title       = 'Contact Us';
$page_description = 'Get in touch with Bogar Veera Marma Kalari in Paravila, Thiruvananthapuram — book a trial class, enquire about Marma Therapy, or visit us.';
$canonical_path    = '/contact.php';

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Contact</span>
        <h1>Get in Touch</h1>
        <p class="lead">Questions, enrollment, or just curious? We'd love to hear from you.</p>
      </div>
    </div>
  </section>

  <section class="bg-white" id="enquiry">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5 reveal">
          <div class="contact-info-card h-100">
            <h2 class="text-white h4 mb-4">Academy Details</h2>
            <div class="info-item">
              <i class="fa-solid fa-location-dot"></i>
              <span><?= h(CONTACT_ADDRESS) ?></span>
            </div>
            <div class="info-item">
              <i class="fa-solid fa-phone"></i>
              <a href="tel:<?= h(CONTACT_PHONE_LINK) ?>" style="color:var(--color-cream)"><?= h(CONTACT_PHONE) ?></a>
            </div>
            <div class="info-item">
              <i class="fa-brands fa-whatsapp"></i>
              <a href="https://wa.me/<?= h(CONTACT_WHATSAPP) ?>" target="_blank" rel="noopener" style="color:var(--color-cream)">Chat on WhatsApp</a>
            </div>
            <div class="info-item">
              <i class="fa-solid fa-envelope"></i>
              <a href="mailto:<?= h(CONTACT_EMAIL) ?>" style="color:var(--color-cream)"><?= h(CONTACT_EMAIL) ?></a>
            </div>
            <div class="info-item">
              <i class="fa-solid fa-clock"></i>
              <span>Mon&ndash;Sat: 6:00 AM &ndash; 7:30 PM<br>Sun: 7:00 AM &ndash; 1:00 PM</span>
            </div>
            <div class="d-flex gap-2 mt-4">
              <?php if (SOCIAL_FACEBOOK): ?><a href="<?= h(SOCIAL_FACEBOOK) ?>" target="_blank" rel="noopener" class="btn btn-outline-cream btn-sm rounded-circle" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
              <?php if (SOCIAL_INSTAGRAM): ?><a href="<?= h(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener" class="btn btn-outline-cream btn-sm rounded-circle" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><?php endif; ?>
              <?php if (SOCIAL_YOUTUBE): ?><a href="<?= h(SOCIAL_YOUTUBE) ?>" target="_blank" rel="noopener" class="btn btn-outline-cream btn-sm rounded-circle" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-lg-7 reveal">
          <h2 class="h4 mb-4">Send Us a Message</h2>
          <form id="contactForm" action="<?= BASE_URL ?>/includes/contact-handler.php" method="post" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" required minlength="2" maxlength="100">
                <div class="invalid-feedback">Please enter your name.</div>
              </div>
              <div class="col-md-6">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9+\-\s]{7,15}">
                <div class="invalid-feedback">Please enter a valid phone number.</div>
              </div>
              <div class="col-12">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required>
                <div class="invalid-feedback">Please enter a valid email.</div>
              </div>
              <div class="col-12">
                <label for="program" class="form-label">Program of Interest</label>
                <select class="form-select" id="program" name="program">
                  <option value="">Select a program (optional)</option>
                  <option value="Kids Kalari">Kids Kalari</option>
                  <option value="Teens & Adults">Teens &amp; Adults</option>
                  <option value="Women's Self-Defense">Women's Self-Defense</option>
                  <option value="Marma Therapy">Marma Therapy</option>
                  <option value="Advanced Weapons Training">Advanced Weapons Training</option>
                  <option value="Online Foundation Classes">Online Foundation Classes</option>
                </select>
              </div>
              <div class="col-12">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control" id="message" name="message" rows="4" required minlength="10" maxlength="2000"></textarea>
                <div class="invalid-feedback">Please enter a message (at least 10 characters).</div>
              </div>
              <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
              <div class="col-12">
                <button type="submit" class="btn btn-maroon btn-lg rounded-pill px-5">Send Message</button>
              </div>
              <div class="col-12">
                <div id="contactFormStatus" class="d-none" role="alert"></div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream">
    <div class="container reveal">
      <div class="section-title">
        <span class="eyebrow">Find Us</span>
        <h2>Visit Our Kalari</h2>
        <div class="motif-divider"></div>
      </div>
      <iframe class="map-frame" src="<?= h(CONTACT_MAP_EMBED) ?>" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map location of <?= h(SITE_NAME) ?>"></iframe>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
