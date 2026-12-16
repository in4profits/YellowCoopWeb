<?php
$page_title = 'AI Readiness Self-Check: see where you stand in 5 minutes';
$page_desc = '18 questions, about 5 minutes. See where your company stands on AI across six areas, with a score, a six-area breakdown, and your top 3 next steps.';
$page_path = '/ai-readiness-check/';
$active = '';
require __DIR__ . '/../includes/header.php';
$areas = [
  ['Data', 'Where your key business data lives and who owns it, how clean it is, and whether file-sharing permissions are reviewed.'],
  ['Governance and policy', 'Whether you have a written AI use policy, one person accountable for AI decisions, and a check of vendor terms before adopting an AI tool.'],
  ['Security', 'Multi-factor authentication, knowing which AI tools staff use, and tested backups with a written incident response plan.'],
  ['People and skills', 'Whether leadership agrees on what AI should do for the business, staff are trained on safe AI use, and someone has time to run a pilot.'],
  ['Use cases and value', 'Whether you have picked AI use cases tied to a business result, know the baseline today, and have an executive sponsor and a budget.'],
  ['Tools and infrastructure', 'Whether core systems are cloud-based or able to connect through APIs, staff use business-grade AI licenses, and whoever supports your IT can support AI tools.'],
];
$samples = [
  'Do you know where your key business data lives and who owns each set?',
  'Do you have a written AI use policy that says which tools, which data, and who approves?',
  'Is multi-factor authentication on for email and all key business systems?',
];
$faqs = [
  ['How long does it take?', '18 questions, about 5 minutes.'],
  ['What do you do with my data?', 'Your score and tier are shown free. No email is needed to see them. An email unlocks the full breakdown and top 3 next steps. We\'ll use your details to show your full results and, if you tick the box, to follow up about your results. We store your answers and contact details in our CRM. We don\'t sell your data. You can ask us to delete it any time at info@yellowcoop.com.'],
  ['Is this an audit?', 'No. This self-check is a quick self-assessment for discussion. It is not an audit, a security assessment, or legal or compliance advice, and your results depend on your answers.'],
];
$start_url = 'https://yellowcoop-ai-check.apps.grok.bot/?utm_source=yellowcoop&utm_medium=site&utm_content=ai-readiness-check';
?>
<section class="container page-hero">
  <span class="eyebrow">Self-check</span>
  <h1>AI Readiness Self-Check: see where you stand in 5 minutes</h1>
  <p>18 questions, about 5 minutes, see where you stand on AI.</p>
  <div class="ctas" style="margin-top:18px">
    <a class="btn btn-y" href="<?= e($start_url) ?>">Start the self-check</a>
    <a class="btn btn-ghost" href="/contact/">Book a 30-min call</a>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>What you'll get</h2>
    <div class="grid-3">
      <div class="card"><h3>Your score</h3><p>An overall score from 0 to 100 and a readiness tier, with a one-sentence meaning and your biggest gap.</p></div>
      <div class="card"><h3>A six-area breakdown</h3><p>How you score in each of the six areas below, so you can see where the gaps are.</p></div>
      <div class="card"><h3>Your top 3 next steps</h3><p>Three practical next steps, focused on your lowest-scoring areas.</p></div>
    </div>
    <p class="muted" style="margin-top:18px">Your score and tier are shown free. An email unlocks the full breakdown and top 3 next steps.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>The six areas</h2>
    <div class="grid-3">
      <?php foreach ($areas as [$name, $line]): ?>
      <div class="card"><h3><?= e($name) ?></h3><p><?= e($line) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Sample questions</h2>
    <p class="lead">Each question has four answers to choose from, plus "Not sure."</p>
    <ol style="margin-left:20px;max-width:760px">
      <?php foreach ($samples as $q): ?><li style="margin-bottom:8px"><?= e($q) ?></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Questions about the self-check</h2>
    <div class="faq">
      <?php foreach ($faqs as [$q, $a]): ?>
      <details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
      <?php endforeach; ?>
    </div>
    <p class="muted small" style="margin-top:18px">We'll use your details to show your full results and, if you tick the box, to follow up about your results. We store your answers and contact details in our CRM. We don't sell your data. You can ask us to delete it any time at info@yellowcoop.com. See our <a href="/privacy/">Privacy Policy</a>.</p>
    <div class="ctas" style="margin-top:24px">
      <a class="btn btn-y" href="<?= e($start_url) ?>">Start the self-check</a>
      <a class="btn btn-ghost" href="/contact/">Book a 30-min call</a>
    </div>
  </div>
</section>
<script type="application/ld+json"><?= json_encode([
  '@context' => 'https://schema.org', '@type' => 'FAQPage',
  'mainEntity' => array_map(function ($f) { return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]]; }, $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
