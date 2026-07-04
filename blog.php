<?php
require_once __DIR__ . '/includes/config.php';

$page_slug        = 'blog';
$page_title       = 'Blog & Articles';
$page_description = 'Articles on Kalaripayattu history, training tips, Marma Therapy, and life at Bogar Veera Marma Kalari in Paravila, Thiruvananthapuram.';
$canonical_path    = '/blog.php';

$posts = load_json_data('blog.json');

include __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <section class="hero" style="min-height:40vh;">
    <div class="container">
      <div class="hero-content">
        <span class="eyebrow">Blog</span>
        <h1>Articles &amp; Insights</h1>
        <p class="lead">Stories, guides, and reflections on Kalaripayattu and traditional Marma Therapy healing.</p>
      </div>
    </div>
  </section>

  <section class="bg-white">
    <div class="container">
      <div class="row g-4">
        <?php foreach ($posts as $post): $d = new DateTime($post['date']); ?>
        <div class="col-md-6 col-lg-4 reveal">
          <article class="card blog-card h-100">
            <img src="<?= BASE_URL . h($post['image']) ?>" class="card-img-top" alt="<?= h($post['title']) ?>" loading="lazy">
            <div class="card-body d-flex flex-column">
              <p class="blog-meta mb-2"><i class="fa-regular fa-calendar"></i> <?= h($d->format('d M Y')) ?> &nbsp;&bull;&nbsp; <?= h($post['author']) ?></p>
              <h2 class="card-title h5"><?= h($post['title']) ?></h2>
              <p class="card-text text-muted small flex-grow-1"><?= h($post['excerpt']) ?></p>
              <div class="blog-tags mb-3">
                <?php foreach ($post['tags'] as $tag): ?>
                <span class="badge rounded-pill"><?= h($tag) ?></span>
                <?php endforeach; ?>
              </div>
              <a href="<?= BASE_URL ?>/blog.php?post=<?= h(urlencode($post['id'])) ?>" class="btn btn-outline-dark btn-sm rounded-pill align-self-start">Read More</a>
            </div>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
