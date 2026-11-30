<?php
// Prev/next chevrons overlaid on a post's hero image (Option A).
// Order = load_posts() (sitemap.xml order, newest first), same as blog.php.
// "Previous" = the older post, "Next" = the newer post.
// Usage in posts/<slug>.php, wrapping the hero:
//   wrap the hero img in <div class="yc-pager"> ... </div> and include this file right after the img (see BOTS.md).
require_once __DIR__ . '/config.php';
$__pg_slug = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');
$__pg_posts = load_posts(dirname(__DIR__));
$__pg_prev = $__pg_next = null;
foreach ($__pg_posts as $__pg_i => $__pg_p) {
    if ($__pg_p['slug'] === $__pg_slug) {
        $__pg_prev = $__pg_posts[$__pg_i + 1] ?? null; // older
        $__pg_next = $__pg_i > 0 ? $__pg_posts[$__pg_i - 1] : null; // newer
        break;
    }
}
$__pg_h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
?>
<?php if ($__pg_prev): ?><a class="yc-pg prev" href="<?= $__pg_h($__pg_prev['url']) ?>" aria-label="Previous post: <?= $__pg_h($__pg_prev['title']) ?>"><span class="c"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg></span><span class="t" aria-hidden="true"><?= $__pg_h($__pg_prev['title']) ?></span></a><?php endif; ?>
<?php if ($__pg_next): ?><a class="yc-pg next" href="<?= $__pg_h($__pg_next['url']) ?>" aria-label="Next post: <?= $__pg_h($__pg_next['title']) ?>"><span class="c"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg></span><span class="t" aria-hidden="true"><?= $__pg_h($__pg_next['title']) ?></span></a><?php endif; ?>
