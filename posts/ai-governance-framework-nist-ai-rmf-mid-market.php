<?php
$title = 'A Lightweight AI Governance Framework for Mid-Market Companies, Built on the NIST AI RMF — Yellow Coop';
$seo_title = 'Lightweight AI Governance Framework | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'A lightweight AI governance framework built on the NIST AI RMF: name AI owners, keep an AI register, tier uses by risk, and set a review cadence.';
$meta_keywords = 'AI governance framework, NIST AI RMF, AI risk management, AI inventory, AI risk tiering';
$pillar = 'Secure';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($seo_title ?? $title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords, ENT_QUOTES, 'UTF-8'); ?>">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body {
            height: 100%;
            background: #111;
            color: #ddd;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
        }
        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            padding: 24px 24px 0;
            text-align: left;
            max-width: 40rem;
            margin: 0 auto;
            width: 100%;
        }
        a { color: #fff; }
        a:hover { text-decoration: underline; }
        .hero {
            max-width: 100%;
            height: auto;
            margin: 0 0 24px;
        }
        article h1 {
            font-size: 28px;
            font-weight: 600;
            color: #fff;
            margin-bottom: 8px;
            line-height: 1.25;
        }
        article .meta {
            font-size: 14px;
            color: #999;
            margin-bottom: 28px;
        }
        article h2 {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
            margin: 32px 0 12px;
            line-height: 1.3;
        }
        article h3 {
            font-size: 17px;
            font-weight: 600;
            color: #fff;
            margin: 24px 0 10px;
            line-height: 1.35;
        }
        article p {
            font-size: 16px;
            line-height: 1.65;
            margin-bottom: 14px;
            color: #ddd;
        }
        article ul, article ol {
            margin: 0 0 16px 1.35rem;
            padding: 0;
        }
        article li {
            font-size: 16px;
            line-height: 1.65;
            margin-bottom: 8px;
        }
        article strong { color: #fff; font-weight: 600; }
        article em { font-style: italic; }
        footer {
            text-align: center;
            padding: 20px 16px 28px;
            font-size: 14px;
            line-height: 1.6;
            color: #bbb;
        }
        footer a {
            color: #fff;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
        footer .links {
            margin-bottom: 6px;
        }
        footer .sep {
            margin: 0 10px;
            color: #666;
        }
    </style>
<?php include __DIR__ . '/../includes/post-head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/../includes/post-nav.php'; ?>
    <div class="page">
        <main id="main" class="wrap">
            <article>
                <div class="yc-pager"><img class="hero" src="/posts/images/ai-governance-framework-nist-ai-rmf-mid-market-hero.webp" width="1280" height="720" fetchpriority="high" alt="Four grey wireframe quadrants connected by dotted orbital arcs around a central register card with stacked tier bars, the top bar glowing amber and linked to an amber owner node, against a dark background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>A Lightweight AI Governance Framework for Mid-Market Companies, Built on the NIST AI RMF</h1>
                <p class="meta">2026-11-25 · By the Yellow Coop Team</p>

                <p>Somewhere in your company, someone is using an AI tool you haven't heard of. That's not a scandal; it's Tuesday. The takeaway up front: <strong>a workable AI governance framework for a mid-market company comes down to four habits: name who owns AI decisions, keep an AI register, tier uses by risk, and review on a schedule.</strong> You don't need a committee the size of a jury. You need a short list of owners and a spreadsheet someone actually updates.</p>

                <p>The scaffolding comes from the U.S. National Institute of Standards and Technology (NIST), which publishes a free, voluntary framework for exactly this.</p>

                <h2>What the NIST AI RMF is (and isn't)</h2>

                <p>The <a href="https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf">NIST AI Risk Management Framework, AI RMF 1.0 (NIST AI 100-1)</a>, published January 26, 2023, is "intended to be voluntary" and flexible for "organizations of all sizes and in all sectors." Its core has four functions: <strong>Govern, Map, Measure, and Manage</strong>. NIST describes Govern as "a cross-cutting function" that informs the other three, and says the framework's actions "do not constitute a checklist." Good news: you're allowed to pick what fits.</p>

                <p>Two notes on currency. NIST's <a href="https://www.nist.gov/itl/ai-risk-management-framework">AI RMF page</a> states that AI RMF 1.0 "is being revised as part of the White House AI Action Plan," so expect updates. And for chatbots and other generative AI (tools that create text, images, or code), NIST published the <a href="https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.600-1.pdf">Generative AI Profile (NIST AI 600-1)</a> on July 26, 2024. It lists 12 risks "unique to or exacerbated by" generative AI, including confabulation (confidently stated but false output, a.k.a. hallucinations), data privacy, information security, and value chain and component integration (problems hidden in third-party models and data).</p>

                <p>Here's how to turn that into something a mid-market leadership team can run.</p>

                <h2>Govern: decide who owns AI decisions</h2>

                <p>The AI RMF calls for roles, responsibilities, and lines of communication for AI risk to be "documented and... clear to individuals and teams throughout the organization" (GOVERN 2.1). A lightweight version:</p>

                <ul>
                    <li><strong>Executive owner.</strong> One leader accountable for AI risk and spend. Not the most enthusiastic person; the one who can say no.</li>
                    <li><strong>Review group.</strong> Three to five people covering operations, IT or security, finance, and whoever handles legal and HR questions.</li>
                    <li><strong>Tool owners.</strong> Every AI tool in use gets one named person responsible for how it's configured and used.</li>
                    <li><strong>Decision rights.</strong> Write down who can approve a new tool at each risk tier (below).</li>
                </ul>

                <h2>Map: build an AI register</h2>

                <p>NIST lists "mechanisms are in place to inventory AI systems" as a governance outcome (GOVERN 1.6). Your inventory, or register, can be a shared spreadsheet with these columns:</p>

                <ul>
                    <li>Tool or feature name, vendor, and tool owner</li>
                    <li>Business use, in one sentence</li>
                    <li>Data it touches (customer, employee, financial, health, none)</li>
                    <li>Whether its output affects decisions about people</li>
                    <li>Human review step, if any</li>
                    <li>Risk tier and next review date</li>
                </ul>

                <p>Don't forget AI features switched on inside software you already pay for. Those count, and they are the easiest to miss.</p>

                <h2>Tier uses by risk</h2>

                <p>The framework calls for processes to "determine the needed level of risk management activities based on the organization's risk tolerance" (GOVERN 1.3). Three tiers keep it simple:</p>

                <ul>
                    <li><strong>Tier 1, low.</strong> Internal drafting or summarizing with no sensitive data. Approved by the tool owner.</li>
                    <li><strong>Tier 2, moderate.</strong> Customer-facing content or confidential data. Approved by the review group, with a human checking output.</li>
                    <li><strong>Tier 3, high.</strong> Output that influences decisions about people, such as hiring, pay, credit, or eligibility. Approved by the executive owner, with documented testing and counsel's input.</li>
                </ul>

                <p>Why Tier 3 deserves the extra care: lawmakers are writing rules for it. Colorado's 2024 AI law (SB24-205) was repealed and reenacted by Senate Bill 26-189, signed in May 2026, with requirements for developers and deployers of automated decision-making technology used in consequential decisions taking effect January 1, 2027, according to the <a href="https://coag.gov/ai/">Colorado Attorney General's office</a>. Your state may differ; the tiering habit travels.</p>

                <h2>Measure: test before and during use</h2>

                <p>NIST says "AI systems should be tested before their deployment and regularly while in operation." For a mid-market company, that means running a tool on a sample of your real work, comparing output against what a qualified employee would produce, and logging errors. Confabulation is the risk to watch: confident and wrong is the worst combination in a customer email.</p>

                <h2>Manage: set a review cadence</h2>

                <p>The AI RMF asks organizations to plan "ongoing monitoring and periodic review," including "determining the frequency of periodic review" (GOVERN 1.5), and to have post-deployment monitoring plans that cover incident response and decommissioning (MANAGE 4.1). A starting cadence:</p>

                <ul>
                    <li><strong>Tier 3:</strong> quarterly</li>
                    <li><strong>Tier 2:</strong> twice a year</li>
                    <li><strong>Tier 1:</strong> annually</li>
                    <li><strong>Any tier:</strong> immediately when the vendor changes its model or terms, the tool gets new data access, or something goes wrong</li>
                </ul>

                <p>Retire tools on purpose, too. Shutting off access and deleting data are part of governance (GOVERN 1.7 covers decommissioning).</p>

                <h2>Where ISO/IEC 42001 fits</h2>

                <p>If a large customer asks about formal AI management, <a href="https://www.iso.org/standard/42001">ISO/IEC 42001:2023</a> (published December 2023) is the international standard that "specifies requirements for establishing, implementing, maintaining, and continually improving" an AI management system. ISO describes it as a management system standard using the Plan-Do-Check-Act method. The register, tiers, and cadence above are a sensible on-ramp if you ever pursue it.</p>

                <h2>The bottom line</h2>

                <p>AI governance doesn't have to be a binder nobody reads. Owners, a register, risk tiers, and a calendar get you most of the way, and they make every future AI decision faster.</p>

                <p>If you want help setting it up, Yellow Coop's work includes an <a href="https://yellowcoop.com/what-we-do/">AI use policy (which tools, which data, who approves), AI data readiness, and an AI adoption plan</a> tied to hours saved and headcount. We can advise through a <a href="https://yellowcoop.com/how-we-engage/">Virtual engagement or own it through a Fractional one</a> at 1 to 4 days a week. <a href="https://yellowcoop.com/contact/">Let's talk</a>.</p>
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
