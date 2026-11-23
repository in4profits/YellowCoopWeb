<?php
$title = 'Citizen Developer Governance: A Practical Guide to Staff-Built and Vibe-Coded Apps — Yellow Coop';
$seo_title = 'Citizen Developer Governance | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'Staff-built and AI-coded apps are spreading. Sort them by risk, give each an owner, and review anything touching customer data, logins, or money.';
$meta_keywords = 'citizen developer governance, low-code governance, vibe coding security, shadow IT apps, AI-generated code risk';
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
                <div class="yc-pager"><img class="hero" src="/posts/images/citizen-developer-governance-low-code-vibe-coding-mid-market-hero.webp" width="1280" height="720" fetchpriority="high" alt="Three rows of wireframe app tiles on a dark background, a few in the top row glowing amber with small tags attached, inside a dashed amber boundary"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>Citizen Developer Governance: A Practical Guide to Staff-Built and Vibe-Coded Apps</h1>
                <p class="meta">2026-11-23 · By the Yellow Coop Team</p>

                <p>Your operations manager built an approval app over lunch. Your sales lead asked an AI tool to write a quoting calculator, and it works. Great, until one becomes a system the business can't run without and nobody knows who owns it.</p>

                <p>Here's the takeaway up front: <strong>don't ban staff-built apps. Sort them by risk, give every one an owner, and put real review on anything that touches customer data, logins, or money.</strong> That's citizen developer governance in one sentence.</p>

                <h2>What "citizen development" means (and why it's suddenly everywhere)</h2>

                <p>A <strong>citizen developer</strong> is anyone outside IT who builds software for work. Some use <strong>low-code</strong> platforms (drag-and-drop app builders). Others use AI coding tools, sometimes called <strong>vibe coding</strong>: you describe what you want, and the AI writes most or all of the code.</p>

                <p>The OWASP Foundation, a security nonprofit, maintains a <strong>Citizen Development Top 10</strong> risk list (PDF added December 3, 2025). It started with low-code platforms and now also covers AI-assisted coding and AI agents.</p>

                <p>In a March 24, 2026 blog post for the UK's National Cyber Security Centre (NCSC), Dave Chismon, the NCSC's CTO for Architecture, wrote that the cost and effort curve for "bespoke enough" software is shifting, so organizations will make different choices about "buy vs build vs 'go without.'" He was equally clear that today's AI-written code is not consistently good, safe, or maintainable.</p>

                <h2>The risks are mostly boring (that's what makes them dangerous)</h2>

                <p><strong>Settings nobody checked.</strong> In an August 22, 2021 report, security firm UpGuard said it had notified 47 organizations, including state agencies and large companies, that Microsoft Power Apps portals were exposing a combined 38 million records. The cause was a documented setting: data feeds could be read anonymously unless table permissions were turned on. Microsoft later changed the behavior; its documentation now says that starting with release 9.3.7.x, lists with data feeds enabled require table permissions to work. The warning existed; people missed it.</p>

                <p><strong>Code that looks fine but isn't.</strong> Researchers from NYU and the University of Calgary (Pearce et al., IEEE Symposium on Security and Privacy 2022) had GitHub Copilot complete 89 security-relevant scenarios, producing 1,689 programs. About 40% were vulnerable. Newer data points the same way: Veracode, which sells code-scanning tools, reported on July 30, 2025 that across 80 coding tasks given to more than 100 AI models, the model introduced a known security flaw in 45% of tasks, and security performance was largely flat over time. Those tasks were deliberately built to have a secure and an insecure answer, so this isn't a rate for all code.</p>

                <p><strong>Apps without parents.</strong> OWASP's list flags "asset management failures": staff-built apps get forgotten while still running, or spread across the company without a designated owner, IT monitoring, or a service level agreement.</p>

                <p><strong>Everyone logs in as the builder.</strong> OWASP also warns about "account impersonation," where an app quietly uses its creator's personal credentials, so every user effectively acts as the creator and the audit trail shows one person doing everything.</p>

                <p><strong>The practitioners agree.</strong> A study of 73 Stack Overflow posts and 228 Reddit posts (Luo et al., ESEM 2021, published October 11, 2021) found complaints about vendor lock-in, hard debugging and maintenance, tricky integrations, and pricing that climbs with user counts.</p>

                <h2>A simple three-tier model</h2>

                <p>The NCSC's "vibe coding spectrum" post (June 18, 2026, by Toby W, Principal Security Architect) gives a sensible rule: lean toward full vibe coding for prototypes, demos, and internal tools with limited exposure and no sensitive data. Lean toward careful human work for login and permission logic, sensitive personal data, secrets and credentials, or anywhere a flaw would really hurt. Turn that into three tiers:</p>

                <ul>
                    <li><strong>Tier 1, Sandbox:</strong> prototypes and personal productivity, no customer or employee data. Go build.</li>
                    <li><strong>Tier 2, Team tools:</strong> shared internal apps using company data. Needs a named owner, an entry in your app list, and individual sign-in instead of the creator's credentials.</li>
                    <li><strong>Tier 3, Business-critical:</strong> customer data, payments, logins, anything public-facing, or anything you'd miss within a day. Needs a review by someone who understands the code, security testing, backups, and a handoff plan.</li>
                </ul>

                <p>OWASP's prevention list lines up: tiered risk classification, enforced ownership, version control, and an inventory of apps, components, and users.</p>

                <h2>Five rules to publish</h2>

                <ol>
                    <li><strong>Register it or it doesn't exist.</strong> One shared list: app name, owner, platform, data it touches, who uses it.</li>
                    <li><strong>No personal credentials inside shared apps.</strong> Use each user's own sign-in or a dedicated, limited service account.</li>
                    <li><strong>Nothing public by default.</strong> Check sharing and permission settings before anyone outside the company gets a link.</li>
                    <li><strong>Every app has an owner and an exit.</strong> When the owner leaves, the app gets reassigned or retired.</li>
                    <li><strong>Tier 3 gets a grown-up review.</strong> The NCSC's checklist: review what the AI produces, understand the code, check for vulnerabilities, and verify it does what you expect.</li>
                </ol>

                <h2>Don't kill the golden goose</h2>

                <p>Chismon's post describes one large organization that embraced vibe coding while requiring even the smallest project to have test coverage, automated security testing, and documentation comparable to its critical software. That's the model: guardrails, not a ban. A ban mostly teaches people to stop telling you what they built.</p>

                <h2>The bottom line</h2>

                <p>Staff-built apps are a gift if you can see them and a liability if you can't. Start the list, assign owners, save heavy review for Tier 3.</p>

                <p>If you want help, Yellow Coop's Operate work starts with an <a href="https://yellowcoop.com/what-we-do/">inventory of systems, licenses, and contracts with owners</a>, and our Innovate work lays out build vs buy decisions with cost and risk side by side. A Virtual engagement (1 to 4 hours a week) or a Fractional one (1 to 4 days a week) can <a href="https://yellowcoop.com/how-we-engage/">set up the guardrails</a>. <a href="https://yellowcoop.com/contact/">Start with a call</a>.</p>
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
