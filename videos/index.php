<?php
$page_title = 'Videos';
$page_desc = 'Short videos from Yellow Coop on technology leadership, CIO, CTO, and CISO roles, engagement levels, AI adoption, ways to start, and program delivery.';
$page_path = '/videos/';
$active = '';
require __DIR__ . '/../includes/header.php';
$videos = yc_videos();
?>
<section class="container page-hero">
  <span class="eyebrow">Videos</span>
  <h1>Short videos, with full transcripts</h1>
  <p>Each video runs under a minute. Open a watch page to play it and read the full transcript.</p>
</section>
<section class="container" style="padding-bottom:40px">
  <ul class="video-list video-index">
    <?php foreach ($videos as $k => [$name, $desc, $iso, $len, $uploaded, $slug]): ?>
    <li><a href="/videos/<?= e($slug) ?>/"><img src="/assets/video/yc-v<?= (int) $k ?>-r1-poster.webp" alt="" width="1920" height="1080" loading="lazy"><span><?= e($name) ?></span></a> <span class="muted small"><?= e($len) ?> &middot; captions and transcript</span></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
