<?php
/**
 * Expects (optionally set before include):
 *   $page_title       string  - page-specific title
 *   $page_description string  - page-specific meta description
 *   $page_slug        string  - current file slug, e.g. 'about', used for nav active state
 *   $canonical_path    string  - path portion for canonical URL, e.g. '/about.php'
 */
$page_title       = $page_title ?? '';
$page_description = $page_description ?? SITE_DESCRIPTION;
$canonical_path    = $canonical_path ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h(page_title($page_title)) ?></title>
<meta name="description" content="<?= h($page_description) ?>">
<link rel="canonical" href="<?= h(SITE_URL . $canonical_path) ?>">

<!-- Open Graph -->
<meta property="og:title" content="<?= h(page_title($page_title)) ?>">
<meta property="og:description" content="<?= h($page_description) ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?= h(SITE_URL . $canonical_path) ?>">
<meta property="og:image" content="<?= h(SITE_URL . '/assets/images/og-cover.svg') ?>">

<link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/images/favicon.svg">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@600;700&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<!-- Site styles -->
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="page-<?= h($page_slug ?? '') ?>">

<a class="skip-link" href="#main-content">Skip to main content</a>

<?php include __DIR__ . '/navbar.php'; ?>
