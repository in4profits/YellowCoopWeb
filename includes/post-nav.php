<?php
// Shared top bar for blog posts: skip link and the same nav as the rest of the site (includes/nav.php, links from $nav in config.php).
// Posts keep their own layout and styles; the nav styles come from assets/nav.css (linked in post-head.php).
require_once __DIR__ . '/config.php';
$active = 'insights';
$nav_current = 'true';
?>
<a class="yc-skip" href="#main">Skip to content</a>
<?php include __DIR__ . '/nav.php'; ?>
