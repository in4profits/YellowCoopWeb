<?php
// Expects: $page_title, $page_desc, $page_path (e.g. '/about/'), $active (nav key or '').
// Optional: $page_robots (e.g. 'noindex, follow').
require_once __DIR__ . '/config.php';
$full_title = isset($page_title) && $page_title !== '' ? $page_title . ' | Yellow Coop' : 'Yellow Coop | Fractional & Interim CIO, CTO, CISO Leadership';
$page_desc = $page_desc ?? 'Executive technology leadership sized to the job: virtual, fractional, and interim CIO, CISO, and CTO coverage.';
$page_path = $page_path ?? '/';
$active = $active ?? '';
$page_image = $page_image ?? '/assets/cio-cto-ciso-og-light.png';
// Extra JSON-LD: WebSite on the home page; BreadcrumbList on the track-record case studies.
$extra_ld = [];
if ($page_path === '/') {
    $extra_ld[] = ['@type' => 'WebSite', '@id' => $site['url'] . '/#website', 'name' => 'Yellow Coop', 'url' => $site['url'] . '/', 'publisher' => ['@id' => $site['url'] . '/#org']];
}
if (strpos($page_path, '/track-record/') === 0 && $page_path !== '/track-record/' && !empty($page_title)) {
    $extra_ld[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url'] . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Track Record', 'item' => $site['url'] . '/track-record/'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $page_title, 'item' => $site['url'] . $page_path],
    ]];
}
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($full_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<link rel="canonical" href="<?= e($site['url'] . $page_path) ?>">
<?php if (!empty($page_robots)): ?><meta name="robots" content="<?= e($page_robots) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="Yellow Coop">
<meta property="og:title" content="<?= e($full_title) ?>">
<meta property="og:description" content="<?= e($page_desc) ?>">
<meta property="og:url" content="<?= e($site['url'] . $page_path) ?>">
<?php if (!empty($page_image)): ?>
<meta property="og:image" content="<?= e($site['url'] . $page_image) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>
<?php if (($site['x_handle'] ?? '') !== ''): ?><meta name="twitter:site" content="@<?= e($site['x_handle']) ?>">
<?php endif; ?>
<meta name="theme-color" content="#FBF8F1">
<link rel="icon" href="/assets/mark.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/site.css?v=9">
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org'] + org_schema($site), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php foreach ($extra_ld as $__x): ?><script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org'] + $__x, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-nav">
  <div class="container nav-row">
    <a class="logo" href="/" aria-label="Yellow Coop home">
      <img src="/assets/mark.svg" alt="" width="28" height="24"><span>yellow coop</span>
    </a>
    <button class="nav-toggle" aria-expanded="false" aria-controls="nav-links">Menu</button>
    <nav id="nav-links" class="nav-links" aria-label="Main">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= e($href) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn btn-y" href="<?= e(booking_href($site)) ?>"<?= booking_attrs($site) ?>>Book a 20-min call</a>
    </nav>
  </div>
</header>
<main id="main">
