<?php
// Search and social tags for blog posts. Included just before </head> in every post.
// Uses the post's own $title and $meta_description; reads the date from the post file.
require_once __DIR__ . '/config.php';
$__file = $_SERVER['SCRIPT_FILENAME'] ?? '';
$__slug = basename($__file, '.php');
$__url = $site['url'] . '/posts/' . $__slug . '.php';
$__headline = preg_replace('/\s+[—-]\s+Yellow Coop$/u', '', $title ?? '');
$__desc = $meta_description ?? '';
$__img = $site['url'] . '/posts/images/' . $__slug . '-hero.png';
$__date = '';
if ($__file && preg_match('#<p class="meta">\s*([0-9]{4}-[0-9]{2}-[0-9]{2})#', (string) @file_get_contents($__file), $__m)) { $__date = $__m[1]; }
// Optional $date_modified (YYYY-MM-DD) in the post; otherwise dateModified equals datePublished.
$__modified = $__date;
if (!empty($date_modified) && preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', (string) $date_modified)) {
    $__modified = $date_modified;
}
$__ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        org_schema($site),
        array_filter([
            '@type' => 'BlogPosting',
            'headline' => $__headline,
            'description' => $__desc,
            'image' => $__img,
            'url' => $__url,
            'mainEntityOfPage' => $__url,
            'datePublished' => $__date,
            'dateModified' => $__modified,
            'articleSection' => $pillar ?? ($legacy_pillars[$__slug] ?? null),
            'author' => ['@id' => $site['url'] . '/#org'],
            'publisher' => ['@id' => $site['url'] . '/#org'],
        ]),
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site['url'] . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insights', 'item' => $site['url'] . '/blog.php'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $__headline, 'item' => $__url],
            ],
        ],
    ],
];
?>
<meta name="theme-color" content="#FBF8F1">
<link rel="canonical" href="<?= e($__url) ?>">
<meta property="og:type" content="article">
<meta property="og:site_name" content="Yellow Coop">
<meta property="og:title" content="<?= e($__headline) ?>">
<meta property="og:description" content="<?= e($__desc) ?>">
<meta property="og:url" content="<?= e($__url) ?>">
<meta property="og:image" content="<?= e($__img) ?>">
<?php if ($__date): ?><meta property="article:published_time" content="<?= e($__date) ?>"><?php endif; ?>
<?php if ($__modified): ?><meta property="article:modified_time" content="<?= e($__modified) ?>"><?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<?php if (($site['x_handle'] ?? '') !== ''): ?><meta name="twitter:site" content="@<?= e($site['x_handle']) ?>"><?php endif; ?>
<link rel="icon" href="/assets/mark.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/nav.css?v=1">
<script src="/assets/nav.js?v=1" defer></script>
<script type="application/ld+json"><?= json_encode($__ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?= hubspot_tracking($site) ?>
