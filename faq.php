<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'faq';
$page_title       = 'FAQ';
$page_description = 'Frequently asked questions about joining, training, and booking Marma Therapy sessions at Bogar Veera Marma Kalari.';
$canonical_path    = '/faq.php';

$faqs = load_json_data('faq.json');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">FAQ</span>
        <h1>Frequently Asked Questions</h1>
        <p class="lead">Answers to common questions about joining, training, and Marma Therapy with us.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8 reveal">
          <div class="accordion" id="faqAccordion">
            <?php foreach ($faqs as $index => $faq): $id = 'faq' . $index; ?>
            <div class="accordion-item">
              <h2 class="accordion-header" id="heading<?= h($id) ?>">
                <button class="accordion-button<?= $index === 0 ? '' : ' collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= h($id) ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= h($id) ?>">
                  <?= h($faq['question']) ?>
                </button>
              </h2>
              <div id="collapse<?= h($id) ?>" class="accordion-collapse collapse<?= $index === 0 ? ' show' : '' ?>" aria-labelledby="heading<?= h($id) ?>" data-bs-parent="#faqAccordion">
                <div class="accordion-body text-muted">
                  <?= h($faq['answer']) ?>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="bg-cream text-center">
    <div class="container reveal">
      <h2>Still Have Questions?</h2>
      <p class="text-muted mb-4">Reach out to us directly and we'll be happy to help.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-maroon btn-lg rounded-pill px-5">Contact Us</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
