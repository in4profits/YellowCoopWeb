<?php
$page_title = '';
$page_desc = 'Fractional, virtual, and interim CIO, CTO, and CISO leadership for companies that need a technology executive but not a full-time hire.';
$page_path = '/';
$active = '';
require __DIR__ . '/includes/header.php';
$all_posts = load_posts(__DIR__);
$latest = array_slice($all_posts, 0, 3);
// Key guides, linked from the homepage. A slug that no longer exists is skipped.
$by_slug = [];
foreach ($all_posts as $__p) { $by_slug[$__p['slug']] = $__p; }
$start_here = array_values(array_filter(array_map(function ($slug) use ($by_slug) { return $by_slug[$slug] ?? null; }, [
    'fractional-cto-vs-full-time-cto-vs-msp-decision-guide',
    'soc-2-readiness-guide-mid-market',
    'incident-response-plan-guide-mid-market',
    'cyber-insurance-readiness-guide-mid-market',
    'silent-agent-failures-production-control-plane',
])));
?>
<section class="container hero">
  <h1>Executive technology leadership, <span class="grad">sized to the job.</span></h1>
  <p>CIO, CISO, and CTO coverage from a few hours a week to a full-time interim seat. For companies that need a technology executive and don't need one on payroll yet, or just lost the one they had.</p>
  <div class="ctas">
    <a class="btn btn-y" href="<?= e(booking_href($site)) ?>"<?= booking_attrs($site) ?>>Book a 30-min call</a>
    <a class="btn btn-ghost" href="/how-we-engage/">See how engagements work</a>
    <a class="btn btn-navy" href="/ai-readiness-check/">Take the 5-min AI Readiness Self-Check</a>
  </div>
</section>

<section class="container spectrum" aria-label="What we cover">
  <h2 class="sr-only">What we cover</h2>
  <div class="pcols">
    <div class="pcol">
      <h3>Operate</h3>
      <div class="sub">Chief Information Officer (CIO)</div>
      <p>Systems, vendors, contracts, IT spend, help desk, and the team that runs them.</p>
      <a class="btn btn-y" href="/what-we-do/#operate">Explore Operate <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="pcol">
      <h3>Secure</h3>
      <div class="sub">Chief Information Security Officer (CISO)</div>
      <p>Security questionnaires, cyber insurance requirements, compliance, incident readiness, and AI data policy.</p>
      <a class="btn btn-y" href="/what-we-do/#secure">Explore Secure <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="pcol">
      <h3>Innovate</h3>
      <div class="sub">Chief Technology Officer (CTO)</div>
      <p>Product and platform roadmap, AI adoption, build vs buy, and the engineering team.</p>
      <a class="btn btn-y" href="/what-we-do/#innovate">Explore Innovate <span aria-hidden="true">&rarr;</span></a>
    </div>
  </div>

  <?= yc_video(1) ?>

  <div class="tiers">
    <div class="tier">
      <h3>Virtual</h3><span class="hrs">Advisory · 1 to 4 hours a week</span>
      <p>A sounding board for the CEO. Roadmap reviews, second opinions on vendors and contracts, board and investor prep.</p>
    </div>
    <div class="tier featured">
      <h3>Fractional</h3><span class="hrs">Shared · 1 to 4 days a week</span>
      <p>Owns the technology function part-time. Runs the team, the budget, and the roadmap, and sits in your leadership meetings.</p>
    </div>
    <div class="tier">
      <h3>Interim</h3><span class="hrs">Full-time, fixed term</span>
      <p>Fills the seat while you hire. Stabilizes the team, keeps projects moving, and helps you pick the permanent leader.</p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>When companies call us</h2>
    <div class="grid-4 situations-5">
      <div class="situation"><strong>Your IT leader just left.</strong>Projects stall, vendor contracts renew on autopilot, and nobody owns the roadmap.</div>
      <div class="situation"><strong>The board asked about AI.</strong>Staff already use AI tools. Nobody decided which ones, or what company data goes into them.</div>
      <div class="situation"><strong>A security review is coming.</strong>A customer questionnaire, an insurer, or a SOC 2 audit, and no one owns the answers.</div>
      <div class="situation"><strong>You outgrew "the IT person."</strong>Great at keeping things running. Not hired to set a three-year plan or run a platform decision.</div>
      <a class="situation situation-link" href="/program-management/"><strong>A program is slipping across teams.</strong>Each team reports progress, but the whole program is late and nobody owns the dependencies. <span class="situation-more">Program Management &rarr;</span></a>
    </div>
    <p class="muted" style="margin-top:18px">Not sure where to start? Compare <a href="/cio-vs-cto-vs-ciso/">CIO vs CTO vs CISO</a>, see the <a href="/services/">three ways to start</a>, the <a href="/ai-solutions/">AI work we take on</a>, and <a href="/program-management/">Program Management</a>, or read the <a href="/faq/">FAQ</a>.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Track record</h2>
    <div class="tr-stats">
      <a class="tr-stat" href="/track-record/fedex-rfid-dock-automation.php"><span class="n">$50M</span><span class="l">saved annually</span><span class="s">FedEx</span></a>
      <a class="tr-stat" href="/track-record/fedex-freight-dispatch-platform.php"><span class="n">$100M+</span><span class="l">platform delivered</span><span class="s">FedEx Freight</span></a>
      <a class="tr-stat" href="/track-record/iso-tisax-certification.php"><span class="n">ISO 27001</span><span class="l">and TISAX certified</span><span class="s">Mid-size trucking &amp; logistics carrier</span></a>
      <a class="tr-stat" href="/track-record/zero-trust-security-program.php"><span class="n">&minus;60%</span><span class="l">security incidents</span><span class="s">Agility Solutions</span></a>
    </div>
    <p style="margin-top:18px"><a class="btn btn-ghost" href="/track-record/">See the full track record</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>How an engagement runs</h2>
    <div class="grid-3">
      <div class="step"><span class="eyebrow">Step 1</span><h3>Assess</h3>Systems, spend, contracts, team, and risk. You get a written findings report in plain business language.</div>
      <div class="step"><span class="eyebrow">Step 2</span><h3>Roadmap</h3>A prioritized plan tied to cost, headcount, and risk, sized to the budget you actually have.</div>
      <div class="step"><span class="eyebrow">Step 3</span><h3>Lead</h3>We run the plan at the level of commitment you pick, and adjust it as the business changes.</div>
    </div>
  </div>
</section>

<?php if ($start_here): ?>
<section class="section">
  <div class="container">
    <h2>Start with these guides</h2>
    <ul class="start-list">
      <?php foreach ($start_here as $p): ?>
      <li><a href="<?= e($p['url']) ?>"><?= e($p['title']) ?></a> <span class="muted small"><?= e($p['pillar']) ?></span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
<?php endif; ?>

<?php if ($latest): ?>
<section class="section">
  <div class="container">
    <h2>Latest insights</h2>
    <div class="posts">
      <?php foreach ($latest as $p): ?>
      <a class="post-card" href="<?= e($p['url']) ?>">
        <?php if ($p['img']): ?><img src="<?= e($p['img']) ?>" alt="" loading="lazy" width="640" height="360"><?php else: ?><div class="ph"></div><?php endif; ?>
        <div class="body"><span class="tag"><?= e($p['pillar']) ?></span><h3><?= e($p['title']) ?></h3><span class="date"><?= e($p['date']) ?></span></div>
      </a>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:18px"><a href="/blog.php">All insights →</a></p>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
