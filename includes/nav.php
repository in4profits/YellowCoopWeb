<?php
// Site nav, shared by includes/header.php and includes/post-nav.php. Expects $nav (config.php) and $active.
// Optional $nav_current: aria-current value for the active link ('page' by default; posts use 'true').
$__cur = $nav_current ?? 'page';
$__cur_attr = fn($key) => ($active ?? '') !== '' && $key === $active ? ' aria-current="' . $__cur . '"' : '';
$__on_contact = rtrim(strtok($_SERVER['REQUEST_URI'] ?? '', '?'), '/') === '/contact';
?>
<header class="site-nav">
  <div class="container nav-row">
    <a class="logo" href="/" aria-label="Yellow Coop home">
      <img src="/assets/mark.svg" alt="" width="28" height="24"><span>yellow coop</span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-links">Menu</button>
    <nav id="nav-links" class="nav-links" aria-label="Main">
      <?php foreach ($nav as $i => $item): ?>
      <?php if (empty($item['children'])): ?>
      <div class="nav-item"><a href="<?= e($item['href']) ?>"<?= $__cur_attr($item['key']) ?>><?= e($item['label']) ?></a></div>
      <?php else: $__sub = 'nav-sub-' . $i; ?>
      <div class="nav-item has-sub<?= isset($item['children'][$active ?? '']) ? ' is-active' : '' ?>">
        <a class="nav-parent" href="<?= e($item['href']) ?>"><?= e($item['label']) ?></a>
        <button class="sub-toggle" type="button" aria-expanded="false" aria-controls="<?= $__sub ?>" aria-label="<?= e($item['label']) ?> menu"><span aria-hidden="true"></span></button>
        <ul id="<?= $__sub ?>" class="sub">
          <?php foreach ($item['children'] as $key => [$label, $href]): ?>
          <li><a href="<?= e($href) ?>"<?= $__cur_attr($key) ?>><?= e($label) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
      <?php endforeach; ?>
      <a class="nav-cta" href="/contact/"<?= $__on_contact ? ' aria-current="page"' : '' ?>>Contact</a>
    </nav>
  </div>
</header>
