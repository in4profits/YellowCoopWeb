<?php
$page_title = 'Contact Us: Book a 30-Minute Call';
$page_desc = 'Book a 30-minute call with Yellow Coop about fractional, virtual, or interim technology leadership.';
$page_path = '/contact/';
$active = '';
$show_cta = false;
require __DIR__ . '/../includes/header.php';
$has_form = $site['hs_portal'] !== '' && $site['hs_form'] !== '';
?>
<section class="container page-hero">
  <span class="eyebrow">Contact</span>
  <h1>Start with a 30-minute call.</h1>
  <p>Tell us what's going on: a leader who left, a security review, an AI decision, a platform that's stuck. We'll tell you which level of help fits, or if you don't need us yet.</p>
</section>
<section class="container" style="padding-bottom:56px">
  <div class="grid-2">
    <div class="card">
      <?php if ($site['booking_url'] !== ''): ?>
        <h2>Book a time</h2>
        <p class="muted" style="margin-bottom:14px">Pick a slot that works for you.</p>
        <a class="btn btn-y" href="<?= e($site['booking_url']) ?>"<?= booking_attrs($site) ?>>Book a 30-min call</a>
      <?php elseif ($has_form): ?>
        <h2>Send a note</h2>
        <div id="hs-form"></div>
        <script src="https://js.hsforms.net/forms/embed/v2.js" charset="utf-8"></script>
        <script>
          hbspt.forms.create({ region: <?= json_encode($site['hs_region']) ?>, portalId: <?= json_encode($site['hs_portal']) ?>, formId: <?= json_encode($site['hs_form']) ?>, target: '#hs-form' });
        </script>
      <?php else: ?>
        <h2>Book a time</h2>
        <p class="muted" style="margin-bottom:14px">Pick a slot that works for you.</p>
        <a class="btn btn-y" href="https://calendly.com/yellowcoop-llc/new-meeting" target="_blank" rel="noopener">Book a 30-min call</a>
        <p class="muted" style="margin:22px 0 14px">Prefer email? A short note on your situation is enough. We reply within one business day.</p>
        <a class="btn btn-ghost" href="mailto:<?= e($site['email']) ?>?subject=<?= rawurlencode('30-minute call') ?>"><?= e($site['email']) ?></a>
      <?php endif; ?>
    </div>
    <div class="card">
      <h2>Not ready to talk?</h2>
      <p class="muted" style="margin-bottom:14px">Get the weekly Yellow Coop brief on AI, security, and IT operations.</p>
      <a class="btn btn-ghost" href="<?= e($site['newsletter']) ?>" target="_blank" rel="noopener">Subscribe</a>
      <p class="muted small" style="margin-top:18px">Or email <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a> or call <?= phone_link($site) ?></p>
      <?php if (($site['socials']['x'] ?? '') !== '' || ($site['socials']['linkedin'] ?? '') !== ''): ?><p class="muted small" style="margin-top:6px">Follow Yellow Coop:<?php if (($site['socials']['x'] ?? '') !== ''): ?> <a href="<?= e($site['socials']['x']) ?>" target="_blank" rel="noopener me">@<?= e($site['x_handle']) ?> on X</a><?php endif; ?><?php if (($site['socials']['linkedin'] ?? '') !== ''): ?> &middot; <a href="<?= e($site['socials']['linkedin']) ?>" target="_blank" rel="noopener me">LinkedIn</a><?php endif; ?></p><?php endif; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
