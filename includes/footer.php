<?php
$year = date('Y');
?>
  <a href="#" class="scroll-top" id="scrollTopBtn" aria-label="Scroll to top">
    <i class="fa-solid fa-chevron-up" aria-hidden="true"></i>
  </a>

  <a href="https://wa.me/<?= h(CONTACT_WHATSAPP) ?>" class="whatsapp-btn" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
  </a>

  <footer class="site-footer">
    <div class="footer-top">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6">
            <a href="<?= BASE_URL ?>/index.php" class="footer-brand">
              <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="<?= h(SITE_NAME) ?> logo" width="130" height="63" class="footer-logo">
              <span><?= h(SITE_NAME) ?></span>
            </a>
            <p class="footer-about">Preserving and teaching Kalaripayattu, Kerala's ancient martial art, alongside traditional Marma Therapy healing, with authentic tradition and modern care in Paravila, Thiruvananthapuram.</p>
            <div class="footer-socials">
              <?php if (SOCIAL_FACEBOOK): ?><a href="<?= h(SOCIAL_FACEBOOK) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a><?php endif; ?>
              <?php if (SOCIAL_INSTAGRAM): ?><a href="<?= h(SOCIAL_INSTAGRAM) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><?php endif; ?>
              <?php if (SOCIAL_YOUTUBE): ?><a href="<?= h(SOCIAL_YOUTUBE) ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a><?php endif; ?>
              <?php if (SOCIAL_TWITTER): ?><a href="<?= h(SOCIAL_TWITTER) ?>" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a><?php endif; ?>
            </div>
          </div>

          <div class="col-lg-2 col-md-6">
            <h3 class="footer-heading">Explore</h3>
            <ul class="footer-links">
              <li><a href="<?= BASE_URL ?>/about.php">About the Academy</a></li>
              <li><a href="<?= BASE_URL ?>/gurukkal.php">About the Gurukkal</a></li>
              <li><a href="<?= BASE_URL ?>/history.php">Kalaripayattu History</a></li>
              <li><a href="<?= BASE_URL ?>/classes.php">Programs / Classes</a></li>
              <li><a href="<?= BASE_URL ?>/marma-therapy.php">Marma Therapy</a></li>
              <li><a href="<?= BASE_URL ?>/timetable.php">Timetable</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-6">
            <h3 class="footer-heading">More</h3>
            <ul class="footer-links">
              <li><a href="<?= BASE_URL ?>/gallery.php">Gallery</a></li>
              <li><a href="<?= BASE_URL ?>/events.php">Events</a></li>
              <li><a href="<?= BASE_URL ?>/blog.php">Blog / Articles</a></li>
              <li><a href="<?= BASE_URL ?>/testimonials.php">Testimonials</a></li>
              <li><a href="<?= BASE_URL ?>/faq.php">FAQ</a></li>
            </ul>
          </div>

          <div class="col-lg-4 col-md-6">
            <h3 class="footer-heading">Get in Touch</h3>
            <ul class="footer-contact">
              <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span><?= h(CONTACT_ADDRESS) ?></span></li>
              <li><i class="fa-solid fa-phone" aria-hidden="true"></i><a href="tel:<?= h(CONTACT_PHONE_LINK) ?>"><?= h(CONTACT_PHONE) ?></a></li>
              <li><i class="fa-solid fa-envelope" aria-hidden="true"></i><a href="mailto:<?= h(CONTACT_EMAIL) ?>"><?= h(CONTACT_EMAIL) ?></a></li>
            </ul>
            <form class="newsletter-form" action="<?= BASE_URL ?>/includes/newsletter-handler.php" method="post" novalidate>
              <label for="newsletterEmail" class="form-label small mb-2">Subscribe to our newsletter</label>
              <div class="input-group">
                <input type="email" class="form-control" id="newsletterEmail" name="email" placeholder="you@example.com" required>
                <button class="btn btn-gold" type="submit">Subscribe</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0">&copy; <?= h($year) ?> <?= h(SITE_NAME) ?>. All rights reserved.</p>
        <ul class="footer-legal">
          <li><a href="<?= BASE_URL ?>/sitemap.php">Sitemap</a></li>
          <li><a href="<?= BASE_URL ?>/privacy.php">Privacy Policy</a></li>
          <li><a href="<?= BASE_URL ?>/terms.php">Terms &amp; Conditions</a></li>
        </ul>
      </div>
    </div>
  </footer>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Site scripts -->
  <script type="module" src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
