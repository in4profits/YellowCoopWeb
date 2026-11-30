<?php
// Shared top bar for blog posts: skip link and the same nav links as the rest of the site (from $nav in config.php).
// Posts keep their own layout and styles.
require_once __DIR__ . '/config.php';
?>
<a class="yc-skip" href="#main">Skip to content</a>
<header class="yc-nav"><div class="row">
  <a class="logo" href="/"><img src="/assets/mark.svg" alt="" width="26" height="22"><span>yellow coop</span></a>
  <nav class="links" aria-label="Main">
    <?php foreach ($nav as $__k => [$__label, $__href]): ?>
    <a<?= $__k === 'insights' ? '' : ' class="hide-sm"' ?> href="<?= e($__href) ?>"><?= e($__label) ?></a>
    <?php endforeach; ?>
    <a class="btn" href="<?= htmlspecialchars(booking_href($site), ENT_QUOTES, 'UTF-8') ?>"<?= booking_attrs($site) ?>>Book a call</a>
  </nav>
</div></header>
