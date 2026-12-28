<?php
// Shared renderer for the video watch pages. The page sets $video_n (1..6) before including this file.
require_once __DIR__ . '/config.php';
$__videos = yc_videos();
if (!isset($video_n, $__videos[$video_n])) { http_response_code(404); exit; }
[$vw_name, $vw_desc, $vw_iso, $vw_len, $vw_uploaded, $vw_slug, $vw_page, $vw_page_label, $vw_summary] = $__videos[$video_n];

$page_title = $vw_titles[$video_n];
$page_desc = $vw_descs[$video_n];
$page_path = '/videos/' . $vw_slug . '/';
$active = '';
$page_image = '/assets/video/yc-v' . $video_n . '-r1-poster.webp';
$show_cta = false;
require __DIR__ . '/header.php';

$vw_cues = yc_video_cues($video_n);
$vw_related = array_values(array_filter(array_keys($__videos), fn($k) => $k !== $video_n));
?>
<article class="container watch">
  <nav class="crumbs" aria-label="Breadcrumb"><a href="/videos/">Videos</a> <span aria-hidden="true">/</span> <span aria-current="page"><?= e($vw_name) ?></span></nav>
  <h1><?= e($vw_name) ?></h1>
  <figure class="yc-video">
    <?= yc_video_tag($video_n) ?>
    <figcaption><?= e($vw_len) ?> &middot; captions available</figcaption>
  </figure>
  <?= yc_video_ld_tag(yc_video_ld($video_n, true)) ?>

  <section class="watch-about">
    <h2>About this video</h2>
    <p><?= e($vw_summary) ?></p>
    <p>This video also appears on <a href="<?= e($vw_page) ?>"><?= e($vw_page_label) ?></a>.</p>
  </section>

  <section class="watch-transcript">
    <h2>Full transcript</h2>
    <ol class="transcript">
      <?php foreach ($vw_cues as [$sec, $text]): ?>
      <li><span class="t"><?= sprintf('%d:%02d', intdiv($sec, 60), $sec % 60) ?></span> <?= e($text) ?></li>
      <?php endforeach; ?>
    </ol>
  </section>

  <section class="watch-related">
    <h2>Related videos</h2>
    <ul class="video-list">
      <?php foreach ($vw_related as $k): [$r_name, , , $r_len, , $r_slug] = $__videos[$k]; ?>
      <li><a href="/videos/<?= e($r_slug) ?>/"><img src="/assets/video/yc-v<?= (int) $k ?>-r1-poster.webp" alt="" width="1920" height="1080" loading="lazy"><span><?= e($r_name) ?></span></a> <span class="muted small"><?= e($r_len) ?></span></li>
      <?php endforeach; ?>
    </ul>
    <p><a href="/videos/">All videos</a></p>
  </section>

  <p class="watch-cta"><a class="btn btn-y" href="/contact/">Book a 30-min call</a></p>
</article>
<?php require __DIR__ . '/footer.php'; ?>
