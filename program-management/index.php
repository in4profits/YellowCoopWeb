<?php
$page_title = 'Program Management & Agile Delivery';
$page_desc = 'Program and portfolio management, Agile, Scrum, SAFe, and Kanban delivery, distributed team leadership, and cloud and DevOps delivery. Start with a call.';
$page_path = '/program-management/';
$active = 'program-management';
require __DIR__ . '/../includes/header.php';

$capabilities = [
  [
    'id' => 'program-portfolio',
    'title' => 'Program &amp; portfolio management',
    'lead' => 'Several projects share the same people, budget, and deadlines, and no one sees the whole picture. Status lives in different tools, dependencies surface late, and leadership hears about slips after they happen.',
    'does' => 'We put every project on one list with an owner, a scope, a date, and the dependencies between them. Then we set a reporting rhythm leadership can rely on: what is on track, what is at risk, what was decided, and what needs a decision. Priorities are ranked against the business goals, so the portfolio shows where people and money actually go.',
    'deliverables' => [
      'A portfolio inventory: projects, owners, scope, dates, budget, and status',
      'A dependency and risk log across projects, with owners for each item',
      'A prioritization method tied to business goals, capacity, and cost',
      'A reporting cadence for leadership: status, risks, decisions, and asks',
      'Change control for scope, so new requests are weighed against what is already committed',
      'A governance rhythm: steering meetings with a fixed agenda and written decisions',
    ],
    'when' => [
      'Projects compete for the same people and nobody owns the trade-offs',
      'Leadership gets different status from different teams',
      'Dependencies between teams are found late, often after a missed date',
      'New requests keep landing without a clear view of what they displace',
    ],
  ],
  [
    'id' => 'agile-delivery',
    'title' => 'Agile, Scrum, SAFe, and Kanban delivery',
    'lead' => 'Teams say they are agile, but plans slip, ceremonies drift, and nobody can say how much work a team can finish. Or the company is growing and needs one way of working across several teams.',
    'does' => 'We pick the method that fits the work and the team size, not the one that is fashionable. Scrum for teams that plan in short cycles, Kanban for steady flows of requests, and a lightweight SAFe-based setup when several teams plan together. We measure what teams commit versus what they deliver, and fix the causes of the gap.',
    'deliverables' => [
      'An assessment of how teams plan, build, test, and release today',
      'A delivery setup that fits: Scrum, Kanban, or a lightweight SAFe-based model',
      'Planning and review ceremonies with a clear purpose and owners',
      'Backlogs ranked by capacity, with protected time for architecture and technical debt',
      'Delivery measures such as predictability, cycle time, and change-failure rate',
      'Coaching for team leads, product owners, and Scrum Masters',
    ],
    'when' => [
      'Teams commit to more than they deliver, release after release',
      'Urgent requests keep pushing out planned work',
      'Several teams plan separately and integration happens late',
      'Agile was adopted in name, but delivery did not get more predictable',
    ],
  ],
  [
    'id' => 'distributed-teams',
    'title' => 'Cross-functional &amp; distributed team management',
    'lead' => 'The work depends on engineering, operations, vendors, and business owners, often in different time zones. Handoffs stall, decisions wait for the next overlap in working hours, and ownership is unclear.',
    'does' => 'We set up how the teams work together: who owns what, how decisions get made, and how information moves between time zones. We agree on working hours for overlap, written updates that travel without a meeting, and escalation paths that do not depend on one person being online.',
    'deliverables' => [
      'A team and ownership map across functions, vendors, and locations',
      'Working agreements: overlap hours, response times, and where decisions are recorded',
      'Handoff rules between teams, including acceptance criteria',
      'A communication rhythm that works across time zones',
      'Vendor and partner oversight with written status on a fixed schedule',
      'Onboarding notes so new team members can pick up the process quickly',
    ],
    'when' => [
      'Work waits between teams more than it is worked on',
      'An offshore or vendor team delivers, but no one in-house can judge the result',
      'Decisions stall because the right people are rarely in the same meeting',
      'Teams in different locations use different tools and processes for the same work',
    ],
  ],
  [
    'id' => 'cloud-devops',
    'title' => 'Cloud &amp; DevOps delivery',
    'lead' => 'Releases are manual, slow, or risky, and cloud environments grew without a clear owner. Teams deploy by hand, environments differ, and problems show up in production first.',
    'does' => 'We work in the cloud consoles and pipelines your teams already use on AWS, Google Cloud, and Microsoft Azure. We map how code gets from a developer to production, then put in repeatable builds, automated tests, and release steps, with security checks in the pipeline. Changes stay behind review and approval until you decide otherwise.',
    'deliverables' => [
      'A map of the current path from code to production, with bottlenecks and manual steps',
      'CI/CD pipelines with automated builds, tests, and deployment steps',
      'Automated security checks in the pipeline, with sign-off before production where it matters',
      'Environment and infrastructure setup that can be rebuilt from code',
      'Monitoring and alerting for the services that matter most',
      'Dashboards that show build, release, and delivery status to leadership',
    ],
    'when' => [
      'Releases depend on one person and a long checklist',
      'Cloud costs or environments grew without clear ownership',
      'Production problems are found by users before the team sees them',
      'Security checks happen late, or not at all, before a release',
    ],
  ],
];

$tools = [
  'Planning &amp; tracking' => ['Jira', 'Confluence', 'Azure DevOps Boards', 'Linear', 'Asana', 'Monday.com', 'Smartsheet', 'ClickUp', 'Trello', 'Microsoft Project'],
  'Collaboration' => ['Slack', 'Microsoft Teams', 'Google Workspace', 'Miro', 'Notion'],
  'Cloud consoles' => ['AWS', 'Google Cloud (GCP)', 'Microsoft Azure'],
  'Source control &amp; CI/CD' => ['GitHub / GitHub Actions', 'GitLab CI', 'Azure DevOps Pipelines', 'Jenkins', 'Bitbucket Pipelines', 'CircleCI'],
  'Infrastructure &amp; monitoring' => ['Terraform', 'Docker', 'Kubernetes', 'Datadog', 'Grafana'],
  'IT service &amp; reporting' => ['ServiceNow', 'Jira Service Management', 'Power BI'],
];
?>
<section class="container page-hero">
  <span class="eyebrow">Program Management</span>
  <h1>Program Management &amp; Agile Delivery</h1>
  <p>Programs slip when projects, teams, and vendors each run their own way. Our delivery team runs programs and portfolios, sets up Agile, Scrum, SAFe, or Kanban delivery, and keeps cross-functional and distributed teams moving together, including cloud and DevOps delivery. Start with a 30-minute call so we can confirm the fit before anything is scoped.</p>
  <p style="margin-top:14px"><a class="btn btn-y" href="/contact/">Book a 30-min call</a></p>
</section>

<section class="section">
  <div class="container">
    <h2>When teams call us</h2>
    <div class="grid-4">
      <div class="situation"><strong>A program is slipping across teams.</strong>Each team reports progress, but the whole program is late and nobody can say why.</div>
      <div class="situation"><strong>Delivery is hard to predict.</strong>Teams commit to dates and miss them, and urgent requests keep pushing planned work aside.</div>
      <div class="situation"><strong>Distributed teams lose sync.</strong>Work waits on handoffs between time zones, vendors, and departments.</div>
      <div class="situation"><strong>Releases are slow or risky.</strong>Deployments are manual, environments differ, and problems show up in production first.</div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?= yc_video(6) ?>
  </div>
</section>

<?php foreach ($capabilities as $c): ?>
<section class="pillar container" id="<?= $c['id'] ?>">
  <div class="pillar-head"><h2><?= $c['title'] ?></h2></div>
  <p class="lead"><?= $c['lead'] ?></p>
  <h3 style="margin-bottom:8px">What we do</h3>
  <p style="margin-bottom:22px"><?= $c['does'] ?></p>
  <div class="grid-2">
    <div class="card"><h3>Typical deliverables</h3><ul>
      <?php foreach ($c['deliverables'] as $d): ?><li><?= $d ?></li>
      <?php endforeach; ?>
    </ul></div>
    <div class="card"><h3>You need this when</h3><ul>
      <?php foreach ($c['when'] as $w): ?><li><?= $w ?></li>
      <?php endforeach; ?>
    </ul></div>
  </div>
</section>
<?php endforeach; ?>

<section class="section" id="tools">
  <div class="container">
    <h2>Tools our delivery team works in</h2>
    <p class="lead">We work in the tools your teams already use, and we do not require a switch. If a tool is missing from this list, ask. The method matters more than the brand.</p>
    <div class="grid-3 tool-groups">
      <?php foreach ($tools as $group => $items): ?>
      <div class="card"><h3><?= $group ?></h3>
        <ul class="tool-chips">
          <?php foreach ($items as $t): ?><li><?= e($t) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>How an engagement runs</h2>
    <p class="lead">This is the path for program and delivery work. For ongoing ownership of the technology function, see <a href="/how-we-engage/">How We Engage</a>.</p>
    <div class="grid-4">
      <div class="step"><span class="eyebrow">Step 1</span><h3>Discovery call</h3>About 30 minutes. We confirm the problem, the teams and tools involved, and whether this work is the right fit. If it is not, we will say so.</div>
      <div class="step"><span class="eyebrow">Step 2</span><h3>Short scoped proposal</h3>A written scope: what the first phase includes, what it does not, what access we need, a rough timeline, and how we will work together. Nothing starts until you agree to that scope.</div>
      <div class="step"><span class="eyebrow">Step 3</span><h3>Deliver in cycles</h3>We start with a clear picture of the portfolio and delivery, then set the rhythm, reporting, and fixes in steps your teams can absorb. Each step is reviewed with you before the next one starts.</div>
      <div class="step"><span class="eyebrow">Step 4</span><h3>Handoff and support</h3>Your teams own the process, the boards, and the pipelines. You get written ways of working, and a short support window after handoff. If you want ongoing help, that can move to the levels on <a href="/how-we-engage/">How We Engage</a>.</div>
    </div>
    <p style="margin-top:22px"><strong>Pricing on request.</strong> Scope and level of commitment depend on the number of teams, the state of delivery, and how long the work runs.</p>
  </div>
</section>

<section class="section" id="see-it-done">
  <div class="container">
    <h2>See it done</h2>
    <div class="grid-3">
      <a class="card see-card" href="/track-record/cloud-security-delivery-turnaround.php"><span class="tr-tag">Innovate &middot; Agility Solutions</span><h3>Cloud, Security &amp; Delivery Turnaround</h3><p>A lightweight SAFe-based delivery system, with predictability from 58% to 86&ndash;88%.</p><span class="tr-more">Read the case study &rarr;</span></a>
      <a class="card see-card" href="/track-record/yellow-roadway-merger-it-integration.php"><span class="tr-tag">Operate &middot; Yellow&ndash;Roadway</span><h3>Yellow&ndash;Roadway Merger IT Integration</h3><p>One Agile SDLC and one change process across two merged technology organizations.</p><span class="tr-more">Read the case study &rarr;</span></a>
      <a class="card see-card" href="/track-record/fedex-freight-dispatch-platform.php"><span class="tr-tag">Operate &middot; FedEx Freight</span><h3>FedEx Freight Dispatch Platform</h3><p>A nationwide dispatch platform, built and led with 150+ engineers and consultants across the US, India, and the Philippines.</p><span class="tr-more">Read the case study &rarr;</span></a>
    </div>
    <p class="tr-note">These results come from the executive experience of Yellow Coop's leadership before Yellow Coop. They are not Yellow Coop client engagements.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <p class="lead">Have a program that is slipping, or a delivery team that needs a steadier rhythm? That's what the first call is for.</p>
    <p><a class="btn btn-y" href="/contact/">Book a 30-min call</a></p>
    <p style="margin-top:18px">For AI builds and reviews, see <a href="/ai-solutions/">AI Solutions</a>. For the CIO, CISO, and CTO seats, see <a href="/what-we-do/">What We Do</a>.</p>
  </div>
</section>
<?php
// Page-specific bottom CTA band (this page sells a delivery service, not a seat).
$cta_band_html = '<strong>Not sure where to start?</strong> Tell us what is slipping across your teams, and we will help you find the right next step.';
require __DIR__ . '/../includes/footer.php'; ?>
