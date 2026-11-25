<?php
$title = 'Data Breach Notification Readiness: The Clocks Owners and Operators Need to Know Before an Incident — Yellow Coop';
$seo_title = 'Data Breach Notification Readiness | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'Many data breach notification clocks start at discovery. Learn state, HIPAA, FTC and SEC deadlines, then build a notification kit before an incident.';
$meta_keywords = 'data breach notification, breach notification laws, data breach response plan, breach notification checklist, FTC Safeguards Rule notification';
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
                <div class="yc-pager"><img class="hero" src="/posts/images/data-breach-notification-readiness-guide-mid-market-hero.webp" width="1280" height="720" fetchpriority="high" alt="Three minimalist wireframe clocks with amber time sectors connected to a discovery spark on the left, above a wireframe notification kit box with amber checklist marks, against a dark background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>Data Breach Notification Readiness: The Clocks Owners and Operators Need to Know Before an Incident</h1>
                <p class="meta">2026-11-25 · By the Yellow Coop Team</p>

                <p>A breach is a bad week. Missing a notification deadline during that week makes it a bad year. The takeaway up front: <strong>many data breach notification clocks start at discovery, not when you feel ready.</strong> Figure out who you must tell, by when, and under which rules now, while nothing is on fire. Below are the most common clocks and a checklist for a notification kit you can pull off the shelf.</p>

                <p><em>General information, not legal advice. Confirm your obligations with counsel.</em></p>

                <h2>Why the notification clock matters before anything goes wrong</h2>

                <p>The Federal Trade Commission's <a href="https://www.govinfo.gov/content/pkg/GOVPUB-FT-PURL-gpo173684/pdf/GOVPUB-FT-PURL-gpo173684.pdf">Data Breach Response: A Guide for Business</a> (February 2021) tells businesses to notify law enforcement, other affected businesses, and affected individuals, and to "check state and federal laws or regulations for any specific requirements for your business."</p>

                <p>That "check" is bigger than it sounds. The National Conference of State Legislatures <a href="https://www.ncsl.org/technology-and-communication/security-breach-notification-laws">reports</a> (updated January 17, 2022) that all 50 states, the District of Columbia, Guam, Puerto Rico and the Virgin Islands have laws requiring private businesses to notify individuals of breaches involving personally identifiable information. NCSL notes the laws differ on who must comply, what counts as "personal information" or a breach, and the timing and method of notice. Translation: customers in eight states can mean reading eight laws on the worst day of your quarter.</p>

                <h2>The clocks that most often apply</h2>

                <h3>State laws: the one nearly everyone has</h3>

                <p>Take Washington as an example. <a href="https://app.leg.wa.gov/RCW/default.aspx?cite=19.255.010">RCW 19.255.010</a> (last amended 2019, effective March 1, 2020) requires notice to affected Washington residents "no more than thirty calendar days after the breach was discovered," with limited exceptions such as law enforcement requests. If more than 500 Washington residents need notice from a single breach, the attorney general must also be notified within 30 days. Other states set different deadlines and thresholds, which is why you map them ahead of time.</p>

                <h3>When a vendor holds your data</h3>

                <p>The same Washington law says a business that maintains personal information it doesn't own must notify the owner "immediately following discovery." In plain words: if your payroll provider loses your data, your response depends on how fast they call you. Your contracts should say how fast.</p>

                <h3>Health data: HIPAA</h3>

                <p>Under the <a href="https://www.hhs.gov/hipaa/for-professionals/breach-notification/index.html">HIPAA Breach Notification Rule</a> (45 CFR §§ 164.400–414; HHS page last reviewed July 26, 2013), covered entities must notify affected individuals without unreasonable delay and no later than 60 days after discovering a breach of unsecured protected health information. Breaches affecting 500 or more individuals also go to the HHS Secretary within that window, and breaches affecting more than 500 residents of a state or jurisdiction require notice to prominent media there. Business associates (vendors working with a covered entity's health data) must notify the covered entity within 60 days of discovery.</p>

                <h3>Financial businesses: the FTC Safeguards Rule</h3>

                <p>The FTC's <a href="https://www.federalregister.gov/documents/2023/11/13/2023-24412/standards-for-safeguarding-customer-information">amendment to the Safeguards Rule</a> (published November 13, 2023; effective May 13, 2024) requires financial institutions covered by the rule to notify the FTC "as soon as possible, and no later than 30 days after discovery" of a notification event involving at least 500 consumers. A notification event means unauthorized acquisition of unencrypted customer information. The detail to underline: an event counts as discovered on the first day it is known to any employee, officer, or other agent (other than the person committing the breach). The employee who noticed it Friday and mentioned it Monday started the clock Friday.</p>

                <h3>Public companies: SEC Form 8-K</h3>

                <p>If you're publicly traded, the SEC's <a href="https://www.sec.gov/newsroom/press-releases/2023-139">cybersecurity disclosure rule</a> (Release 33-11216, adopted July 26, 2023) requires an Item 1.05 Form 8-K generally due four business days after the company determines an incident is material. The trigger is the materiality determination, not discovery. Private companies aren't covered.</p>

                <h3>Critical infrastructure: CIRCIA is still pending</h3>

                <p>The Cyber Incident Reporting for Critical Infrastructure Act of 2022 directs CISA to write rules requiring covered entities to report covered cyber incidents within 72 hours and ransom payments within 24 hours. As of CISA's <a href="https://www.cisa.gov/topics/cyber-threats-and-advisories/information-sharing/cyber-incident-reporting-critical-infrastructure-act-2022-circia">CIRCIA page</a> (accessed November 25, 2026), CISA "continues to work on the final rule," and reporting isn't required until the final rule takes effect. CISA encourages voluntary reporting meanwhile.</p>

                <h2>Build your notification kit now: a checklist</h2>

                <ul>
                    <li><strong>Data map.</strong> What personal, health, and financial data you hold, which systems and vendors hold it, and where your customers and employees live.</li>
                    <li><strong>Obligations matrix.</strong> One row per rule: trigger, who gets notified, deadline, and what starts the clock. Have counsel sign off.</li>
                    <li><strong>Contact sheet.</strong> The FTC guide suggests outside counsel with privacy and data security expertise, independent forensic investigators, and local police (or the FBI or U.S. Secret Service), plus the major credit bureaus if Social Security numbers were stolen. Add your cyber insurer.</li>
                    <li><strong>Draft notices.</strong> The FTC guide includes a model letter, and Washington's law lists required contents, such as types of information involved and the time frame of exposure. Pre-draft, then fill in blanks.</li>
                    <li><strong>Decision log.</strong> HHS says covered entities carry the burden of showing required notifications were made or weren't required. Keep a dated record of decisions.</li>
                    <li><strong>Vendor clauses.</strong> Require prompt breach notice to you, in writing, with a named contact.</li>
                    <li><strong>Rehearsal.</strong> Run a tabletop exercise where the facilitator calls out "Day 1, Day 10, Day 25" and the team hits each deadline.</li>
                </ul>

                <h2>The bottom line</h2>

                <p>Notification law is a patchwork, and the clocks don't pause while you look things up. A one-page matrix, a contact sheet, and pre-drafted notices turn a scramble into a checklist.</p>

                <p>If you'd like help, Yellow Coop's Secure work includes a <a href="https://yellowcoop.com/what-we-do/">written incident response plan and a tabletop exercise with leadership</a>, plus vendor risk reviews for the systems that hold your data. We can do it through a <a href="https://yellowcoop.com/how-we-engage/">Virtual advisory engagement or a Fractional one</a>, where we own the <a href="https://yellowcoop.com/cio-vs-cto-vs-ciso/">security program</a> 1 to 4 days a week. <a href="https://yellowcoop.com/contact/">Start with a call</a>.</p>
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
