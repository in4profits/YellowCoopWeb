<?php
$title = 'What 99.9% Uptime Really Means: How to Read a SaaS SLA Before You Sign — Yellow Coop';
$seo_title = 'What 99.9% Uptime Really Means | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = '99.9% uptime still allows about 43 minutes of downtime a month, and credits are small. How to read a SaaS SLA, spot the fine print, and plan around it.';
$meta_keywords = 'SaaS SLA, service level agreement, uptime percentage, 99.9% uptime, SLA service credits';
$pillar = 'Operate';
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
                <div class="yc-pager"><img class="hero" src="/posts/images/saas-sla-uptime-guide-hero.webp" width="1280" height="720" fetchpriority="high" alt="A long row of thin outlined grey vertical ticks with one short highlighted yellow segment under a thin yellow bracket near the right end, and a small outlined clock face at the far right, against a dark background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>What 99.9% Uptime Really Means: How to Read a SaaS SLA Before You Sign</h1>
                <p class="meta">2026-12-09 · By the Yellow Coop Team</p>

                <p>Here's the takeaway: a service level agreement (SLA) is a refund policy, not a promise that your business keeps running. Before you sign, read it for three things: what counts as "down," what you get back, and what you must do to collect. Then plan for the downtime the SLA quietly allows.</p>

                <h2>The nines, translated into minutes</h2>

                <p>Uptime numbers sound almost identical until you convert them into time. Google's Site Reliability Engineering book publishes the math (<a href="https://sre.google/sre-book/availability-table/">Google SRE, Appendix A</a>, 2016):</p>

                <ul>
                    <li><strong>99%:</strong> 7.2 hours of downtime a month, 3.65 days a year</li>
                    <li><strong>99.9%:</strong> 43.2 minutes a month, 8.76 hours a year</li>
                    <li><strong>99.95%:</strong> 21.6 minutes a month, 4.38 hours a year</li>
                    <li><strong>99.99%:</strong> 4.32 minutes a month, 52.6 minutes a year</li>
                </ul>

                <p>Two catches. First, that table assumes no planned downtime, so check whether the vendor's maintenance windows count against the number. Second, more nines are expensive. The same book notes that each step up in reliability can cost 100 times more than the last (<a href="https://sre.google/sre-book/embracing-risk/">Google SRE, "Embracing Risk"</a>). Don't pay for four nines on a tool you'd barely miss for an afternoon.</p>

                <h2>What counts as "down"</h2>

                <p>This is where SLAs differ most, and where the fine print earns its keep.</p>

                <p>Take Google Workspace. Its SLA promises 99.9% monthly uptime, but it defines downtime as a period when the user interface has more than a five percent user error rate, measured on Google's servers (<a href="https://workspace.google.com/terms/sla.html">Google Workspace SLA</a>, last modified Aug 31, 2026). So "painfully slow" or "broken for a handful of people" may not count.</p>

                <p>Or take Amazon's compute SLA. The 99.99% region-level promise applies only when you run servers across two or more availability zones (separate data center locations). A single server gets 99.5% (<a href="https://aws.amazon.com/compute/sla/">AWS Compute SLA</a>, updated May 25, 2022). The headline number often depends on how you set things up.</p>

                <h2>What you get back (spoiler: not your lost sales)</h2>

                <p>SLA remedies are credits against future bills, not checks.</p>

                <ul>
                    <li><strong>AWS compute:</strong> a 10% credit if region-level uptime falls below 99.99% but stays at or above 99%, 30% below 99%, and 100% below 95%. Credits apply only to future payments and "will not entitle you to any refund" (<a href="https://aws.amazon.com/compute/sla/">AWS</a>).</li>
                    <li><strong>Google Workspace:</strong> 3, 7, or 15 days of service added, depending on how far uptime falls, capped at 15 days per month (<a href="https://workspace.google.com/terms/sla.html">Google</a>).</li>
                </ul>

                <p>Both call the SLA your "sole and exclusive" remedy. Here's an illustration, not a real invoice: say a tool costs you $2,000 a month and goes dark for five hours in a 30-day month. That's about 99.3% uptime. Under a credit table like AWS's, you'd get 10%, or $200. Now price five hours with no order entry, no scheduling, or no customer portal. The credit won't cover it.</p>

                <h2>The fine print that decides whether you collect</h2>

                <ul>
                    <li><strong>You usually have to ask.</strong> Google requires a support case within 30 days of becoming eligible. AWS wants a claim by the end of the second billing cycle, with your own request logs as evidence. Miss the window and the credit is gone.</li>
                    <li><strong>Exclusions.</strong> Expect carve-outs for force majeure, your own equipment, and internet problems outside the vendor's network.</li>
                    <li><strong>Resellers.</strong> If you bought through a partner, Google routes the claim through them.</li>
                    <li><strong>Support is separate.</strong> Uptime says nothing about how fast a human answers when something breaks. Look for response-time commitments by severity.</li>
                </ul>

                <p>These terms vary enough that an industry group presented Cloud SLA Standardisation Guidelines to the European Commission back in 2014, aimed at helping business users get the most out of cloud services (<a href="https://digital-strategy.ec.europa.eu/en/news/cloud-service-level-agreement-standardisation-guidelines">European Commission</a>, Jun 26, 2014). A decade later, you still have to read each one.</p>

                <h2>A pre-signature checklist</h2>

                <p>Ask the vendor, in writing:</p>

                <ol>
                    <li>What is the uptime commitment, and which plan tier does it cover?</li>
                    <li>How is downtime defined and measured? Does slowness count?</li>
                    <li>Are maintenance windows excluded, and how much notice do we get?</li>
                    <li>What is the credit schedule, and what's the cap?</li>
                    <li>How and by when do we claim?</li>
                    <li>Do repeated misses give us the right to exit? If not, can we add one?</li>
                    <li>What are support response times for a critical outage?</li>
                    <li>Is there a public status page and a written incident report after major outages?</li>
                </ol>

                <h2>Plan for the downtime you're allowed</h2>

                <p>An SLA tells you how much downtime the vendor considers acceptable. Your job is deciding whether <em>you</em> can live with it. List your critical tools, note each one's allowed downtime, and ask: what do we do for those 43 minutes, or those 7 hours? For the truly critical ones, write down a manual fallback before you need it.</p>

                <h2>The bottom line</h2>

                <p>Read an SLA like an insurance policy: definitions first, exclusions second, payout last. Then plan your business continuity around the gap. The Operate work in Yellow Coop's fractional CIO, CTO, and CISO seat includes an inventory of systems and contracts with renewal dates, and provider reviews with service levels you can hold them to. If your contracts renew before anyone reads them, <a href="https://yellowcoop.com/contact/">let's talk</a>.</p>

                <h2>Sources</h2>
                <ul>
                    <li><a href="https://sre.google/sre-book/availability-table/">Google, Site Reliability Engineering (O'Reilly, 2016), Appendix A: Availability Table</a></li>
                    <li><a href="https://sre.google/sre-book/embracing-risk/">Marc Alvidrez, "Embracing Risk," Site Reliability Engineering (Google/O'Reilly, 2016), Chapter 3</a></li>
                    <li><a href="https://workspace.google.com/terms/sla.html">Google, Google Workspace Service Level Agreement, last modified Aug 31, 2026</a></li>
                    <li><a href="https://aws.amazon.com/compute/sla/">Amazon Web Services, Amazon Compute Service Level Agreement, last updated May 25, 2022</a></li>
                    <li><a href="https://digital-strategy.ec.europa.eu/en/news/cloud-service-level-agreement-standardisation-guidelines">European Commission, Cloud Service Level Agreement Standardisation Guidelines, news article, Jun 26, 2014</a></li>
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
