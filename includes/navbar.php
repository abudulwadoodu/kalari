<?php
$current = $page_slug ?? '';
$nav_items = [
    'index'      => ['label' => 'Home', 'href' => '/index.php'],
    'about'      => ['label' => 'About', 'href' => '/about.php'],
    'classes'    => ['label' => 'Programs', 'href' => '/classes.php'],
    'marma'      => ['label' => 'Marma Therapy', 'href' => '/marma-therapy.php'],
    'timetable'  => ['label' => 'Timetable', 'href' => '/timetable.php'],
    'gallery'    => ['label' => 'Gallery', 'href' => '/gallery.php'],
    'contact'    => ['label' => 'Contact', 'href' => '/contact.php'],
];
?>
<header class="site-header sticky-top" id="site-header">
  <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
        <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="<?= h(SITE_NAME) ?> logo" width="180" height="120" class="brand-logo">
        <span class="brand-text">
          <span class="brand-name"><?= h(SITE_NAME) ?></span>
          <span class="brand-tagline"><?= h(SITE_TAGLINE) ?></span>
        </span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php foreach ($nav_items as $slug => $item): ?>
          <li class="nav-item">
            <a class="nav-link<?= $current === $slug ? ' active' : '' ?>" href="<?= BASE_URL . h($item['href']) ?>" <?= $current === $slug ? 'aria-current="page"' : '' ?>><?= h($item['label']) ?></a>
          </li>
          <?php endforeach; ?>
          <li class="nav-item ms-lg-3">
            <a class="btn btn-maroon btn-sm rounded-pill px-3 text-nowrap" href="<?= BASE_URL ?>/contact.php#enquiry">Book a Trial Class</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
