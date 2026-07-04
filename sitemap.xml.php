<?php
/**
 * Dynamically generated XML sitemap.
 * Server should be configured to serve /sitemap.xml via this script
 * (see .htaccess rewrite rule), or rename this file to sitemap.xml
 * and remove the <?php block if a static file is preferred.
 */
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=UTF-8');

$urls = [
    ['loc' => '/index.php', 'priority' => '1.0'],
    ['loc' => '/about.php', 'priority' => '0.8'],
    ['loc' => '/gurukkal.php', 'priority' => '0.7'],
    ['loc' => '/history.php', 'priority' => '0.7'],
    ['loc' => '/classes.php', 'priority' => '0.9'],
    ['loc' => '/marma-therapy.php', 'priority' => '0.9'],
    ['loc' => '/timetable.php', 'priority' => '0.7'],
    ['loc' => '/gallery.php', 'priority' => '0.6'],
    ['loc' => '/events.php', 'priority' => '0.6'],
    ['loc' => '/blog.php', 'priority' => '0.6'],
    ['loc' => '/testimonials.php', 'priority' => '0.6'],
    ['loc' => '/faq.php', 'priority' => '0.5'],
    ['loc' => '/contact.php', 'priority' => '0.8'],
    ['loc' => '/privacy.php', 'priority' => '0.3'],
    ['loc' => '/terms.php', 'priority' => '0.3'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $url): ?>
  <url>
    <loc><?= h(SITE_URL . $url['loc']) ?></loc>
    <priority><?= h($url['priority']) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
