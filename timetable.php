<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'timetable';
$page_title       = 'Class Timetable';
$page_description = 'Weekly class timetable for Bogar Veera Marma Kalari — find timings for Kalaripayattu programs and Marma Therapy sessions.';
$canonical_path    = '/timetable.php';

$timetable = load_json_data('timetable.json');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Schedule</span>
        <h1>Weekly Timetable</h1>
        <p class="lead">Our classes run six days a week across morning and evening batches.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="table-responsive reveal">
        <table class="table timetable-table mb-0">
          <thead>
            <tr>
              <th scope="col">Day</th>
              <th scope="col">Timings &amp; Program</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($timetable as $day): ?>
            <tr>
              <th scope="row"><?= h($day['day']) ?></th>
              <td>
                <?php foreach ($day['slots'] as $slot): ?>
                <div class="mb-1">
                  <span class="fw-semibold"><?= h($slot['time']) ?></span>
                  &mdash; <span class="text-muted"><?= h($slot['program']) ?></span>
                </div>
                <?php endforeach; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="text-muted small mt-3">* Timings may vary on public holidays and during special events. Please confirm via <a href="<?= BASE_URL ?>/contact.php">contact</a> or WhatsApp before visiting for the first time.</p>
    </div>
  </section>

  <section class="bg-cream text-center">
    <div class="container reveal">
      <h2>Not Sure Which Batch Fits You?</h2>
      <p class="text-muted mb-4">Talk to us and we'll help you find the right program and timing.</p>
      <a href="<?= BASE_URL ?>/contact.php#enquiry" class="btn btn-maroon btn-lg rounded-pill px-5">Contact Us</a>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
