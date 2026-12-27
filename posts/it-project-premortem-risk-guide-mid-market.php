<?php
$title = 'IT Project Premortem: How to De-Risk a Big Technology Project Before It Starts — Yellow Coop';
$seo_title = 'IT Project Premortem Guide | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'Big IT projects often run over budget. Use a premortem, small releases, and early stakeholder checks to de-risk your next technology project.';
$meta_keywords = 'IT project risk, project premortem, technology project planning, IT project cost overruns, software implementation risk';
$date_modified = '2026-12-23';
$pillar = 'Innovate';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($seo_title ?? $title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="stylesheet" href="/assets/post.css?v=1">
<?php include __DIR__ . '/../includes/post-head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/../includes/post-nav.php'; ?>
    <div class="page">
        <main id="main" class="wrap">
            <article>
                <div class="yc-pager"><img class="hero" src="/posts/images/it-project-premortem-risk-guide-mid-market-hero.webp" width="1280" height="720" fetchpriority="high" alt="A thin dashed project timeline with six small outlined squares as milestones, a broken gap with two short crack marks near the end where the line turns yellow, and a faint dotted arc looping back from the last square to the first, against a dark background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>IT Project Premortem: How to De-Risk a Big Technology Project Before It Starts</h1>
                <p class="meta">2026-12-04 · By the Yellow Coop Team</p>

                <p>Here's the takeaway: the cheapest time to save a technology project is before it starts. Assume it has already failed, have your team explain why, and build those answers into the plan. Then ship in small pieces so problems show up while they're still small.</p>

                <h2>Why big tech projects go sideways</h2>

                <p>This isn't pessimism. It's the record.</p>

                <p>McKinsey and the University of Oxford studied more than 5,400 IT projects (<a href="https://www.mckinsey.com/capabilities/mckinsey-digital/our-insights/delivering-large-scale-it-projects-on-time-on-budget-and-on-value">McKinsey, Oct 1, 2012</a>). Projects with initial budgets over $15 million ran, on average, <strong>45% over budget and 7% over time, while delivering 56% less value than predicted.</strong> The researchers also found that each additional year of a project's schedule increased cost overruns by 15%, and said 17% of IT projects go so badly they can threaten the company's existence.</p>

                <p>Most mid-market ERP, CRM, or platform projects are smaller than $15 million, so treat those averages as a warning, not a forecast. Small budgets don't guarantee small consequences, though. Harvard Business Review's account by Bent Flyvbjerg and Alexander Budzier (<a href="https://hbr.org/2011/09/why-your-it-project-may-be-riskier-than-you-think">HBR, Sep 2011</a>) describes Levi Strauss's move to a single SAP system. The proposed budget was under $5 million. During the switchover the company couldn't fill orders and closed its three U.S. distribution centers for a week. It later took a $192.5 million charge against earnings, and its CIO resigned.</p>

                <p>The project price tag and the business risk are two different numbers. Plan for the second one.</p>

                <h2>What usually breaks (it's rarely the code)</h2>

                <p>When McKinsey surveyed IT executives, they pointed to four groups of causes. Weak handling of the first two, <strong>strategy and stakeholders</strong> and <strong>technology and content</strong>, caused about half of cost overruns. Team incentives and core project practices accounted for roughly another 40%.</p>

                <p>Two of McKinsey's examples will feel familiar:</p>

                <ul>
                    <li>A bank brought its finance department in only a few months before go-live. The late changes delayed launch by more than three months and cost more than $8 million.</li>
                    <li>Another bank chased a "perfect" data warehouse architecture instead of the actual goal, fixing inconsistent data. It stopped the project after 18 months and almost $10 million.</li>
                </ul>

                <p>Neither failure was a coding bug. Both were questions somebody could have asked on day one.</p>

                <h2>The premortem: imagine the failure first</h2>

                <p>Gary Klein described the premortem in <a href="https://hbr.org/2007/09/performing-a-project-premortem">HBR (Sep 2007)</a>. Before the project starts, the team assumes it has already failed, then each person writes down plausible reasons why. Klein's point is that many people with doubts stay quiet during planning. A premortem makes raising them part of the job instead of a sign of disloyalty.</p>

                <p>There's research behind the framing. In a 1989 study, Deborah Mitchell, J. Edward Russo, and Nancy Pennington found that people's explanations for an event were longer and richer when they treated the outcome as certain rather than uncertain (<a href="https://doi.org/10.1002/bdm.3960020103">Journal of Behavioral Decision Making, 1989</a>). "It failed. Why?" gets better answers than "Could anything go wrong?"</p>

                <h3>How to run one in 60 minutes</h3>

                <ol>
                    <li><strong>Set the scene (5 min).</strong> "It's 18 months from now. The project was a disaster. Leadership wants to know why."</li>
                    <li><strong>Write alone (10 min).</strong> Everyone lists reasons on their own. This keeps the loudest voice from setting the agenda.</li>
                    <li><strong>Go around the room (25 min).</strong> One reason per person per round until the lists run out. Include finance, operations, and the people who'll use the system daily, not only IT and the vendor.</li>
                    <li><strong>Rank and assign (20 min).</strong> Pick the five most likely or most damaging risks. Give each an owner and a specific change to the plan.</li>
                </ol>

                <h2>Turn the answers into a better plan</h2>

                <p>A premortem only helps if it changes something. Common fixes:</p>

                <ul>
                    <li><strong>Bring the "late" stakeholders in early.</strong> If finance, compliance, or a big customer integration showed up on the list, they get a seat at kickoff.</li>
                    <li><strong>Ship in small releases.</strong> The U.S. Digital Service's <a href="https://playbook.cio.gov/">Digital Services Playbook</a> (Play 4) calls for incremental delivery "to reduce the risk of failure" and getting working software into users' hands early. A pilot site or single department goes live before everyone else.</li>
                    <li><strong>Keep the old system available during cutover.</strong> The Levi Strauss story is mainly about a switchover that stopped orders. Have a rollback plan and decide in advance who can call it.</li>
                    <li><strong>Define value before kickoff.</strong> Write down what "worked" means, such as days to close the books or order-entry time, so the team builds toward the goal and not toward architectural perfection.</li>
                    <li><strong>Contract for the long run.</strong> McKinsey describes a bank that got a low unit price, then faced high change and support costs after it was locked in. Read change-order and support terms as closely as the license price.</li>
                    <li><strong>Re-run the premortem at each phase gate.</strong> Risks change once real data and real users show up.</li>
                </ul>

                <h2>The bottom line</h2>

                <p>You can't remove risk from a big technology project, but you can find most of it early and cheaply. An hour of imagined failure now costs far less than a week of real failure at go-live.</p>

                <p>If you're planning a platform change and want someone who has seen these projects up close, Yellow Coop's <a href="https://yellowcoop.com/what-we-do/">fractional CTO work</a> covers build-vs-buy decisions, outsourced partner oversight, and a delivery rhythm leadership can follow. For projects that span several teams and vendors, see our <a href="/program-management/">Program Management &amp; Agile Delivery</a> work. See <a href="https://yellowcoop.com/how-we-engage/">how we engage</a>, or <a href="https://yellowcoop.com/contact/">start with a conversation</a>.</p>

                <p>Related reading: <a href="/posts/scope-custom-software-project-mid-market.php">How to Scope a Custom Software Project Before You Hire a Developer: A Guide for Mid-Market Owners and Operators</a>.</p>

                <h2>Sources</h2>
                <ul>
                    <li><a href="https://www.mckinsey.com/capabilities/mckinsey-digital/our-insights/delivering-large-scale-it-projects-on-time-on-budget-and-on-value">McKinsey &amp; Company with University of Oxford, Delivering large-scale IT projects on time, on budget, and on value, Oct 1, 2012</a></li>
                    <li><a href="https://hbr.org/2011/09/why-your-it-project-may-be-riskier-than-you-think">Bent Flyvbjerg and Alexander Budzier, Why Your IT Project May Be Riskier Than You Think, HBR, Sep 2011</a></li>
                    <li><a href="https://hbr.org/2007/09/performing-a-project-premortem">Gary Klein, Performing a Project Premortem, HBR, Sep 2007</a></li>
                    <li><a href="https://doi.org/10.1002/bdm.3960020103">Mitchell, Russo, and Pennington, Back to the future: Temporal perspective in the explanation of events, Journal of Behavioral Decision Making, 1989</a></li>
                    <li><a href="https://playbook.cio.gov/">U.S. Digital Service, Digital Services Playbook</a></li>
                </ul>
<?php include __DIR__ . '/../includes/post-cta.php'; ?>
            </article>
        </main>
        <footer>
            <div class="links">
                <a href="/">Home</a>
                <span class="sep">·</span>
                <a href="mailto:<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">Contact</a>
                <span class="sep">·</span>
                <a href="<?php echo htmlspecialchars($newsletter, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener">Subscribe</a>
                <span class="sep">·</span>
                <a href="/privacy/">Privacy</a>
                <span class="sep">·</span>
                <?php echo phone_link($site); ?>
            </div>
            &copy; <?php echo (int) $year_start; ?>–<?php echo (int) $year_end; ?> Yellow Coop. All rights reserved.
        </footer>
    </div>
</body>
</html>
