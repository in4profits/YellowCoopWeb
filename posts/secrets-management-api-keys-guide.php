<?php
$title = 'Secrets Management: How to Keep API Keys and Passwords Out of Code, Chat, and Tickets — Yellow Coop';
$seo_title = 'Secrets Management: API Keys and Passwords | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'Secrets such as API keys and passwords leak through code, chat, and tickets. Use this checklist to inventory, store, limit, rotate, and revoke them.';
$meta_keywords = 'secrets management, API key security, hardcoded secrets, secrets sprawl, credential rotation';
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
    <link rel="stylesheet" href="/assets/post.css?v=1">
<?php include __DIR__ . '/../includes/post-head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/../includes/post-nav.php'; ?>
    <div class="page">
        <main id="main" class="wrap">
            <article>
                <div class="yc-pager"><img class="hero" src="/posts/images/secrets-management-api-keys-guide-hero.webp" width="1280" height="720" fetchpriority="high" alt="A warm yellow outlined safe with an amber key and small amber dial in the center, surrounded by faint slate key, chat bubble, and ticket shapes drifting toward the edges, against a dark navy background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>Secrets Management: How to Keep API Keys and Passwords Out of Code, Chat, and Tickets</h1>
                <p class="meta">2026-12-21 · By the Yellow Coop Team</p>

                <p>Passwords, API keys, and access tokens are the keys to your business systems, and they leak in ordinary places: a script, a config file, a chat message, a support ticket. Secrets management means knowing which of these credentials exist, keeping them in a protected store, limiting who can use them, and replacing them after any suspected leak. Those habits shrink the damage when a credential escapes.</p>

                <h2>What counts as a secret</h2>

                <p>OWASP, the nonprofit application security community, lists the usual suspects in its <a href="https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html">Secrets Management Cheat Sheet</a> (last updated December 21, 2026): API keys, database credentials, identity and access management permissions, SSH keys, and certificates. OWASP notes that many organizations keep them hardcoded in source code in plaintext, or scattered through configuration files.</p>

                <p>For an owner or operator, the practical definition is short: a secret is anything that lets software, or a person, prove it is allowed in. That includes the integration key your accounting system uses to talk to your online store, the password a vendor set up for a nightly data feed, and the admin login for your cloud account.</p>

                <h2>Where secrets leak</h2>

                <p>GitGuardian, a secrets detection vendor, reported in <a href="https://blog.gitguardian.com/the-state-of-secrets-sprawl-2026/">The State of Secrets Sprawl 2026</a> (March 17, 2026) that 28,649,024 new hardcoded secrets were added to public GitHub commits in 2025, a 34% increase year over year. Three findings matter beyond software teams:</p>

                <ul>
                    <li><strong>Private repositories are a bigger reservoir.</strong> GitGuardian found internal repositories were roughly 6 times more likely than public ones to contain hardcoded secrets.</li>
                    <li><strong>Collaboration tools are part of the problem.</strong> About 28% of incidents originated entirely outside repositories, in places like Slack, Jira, and Confluence, and those leaks were 13 percentage points more likely to be rated critical than secrets found only in code.</li>
                    <li><strong>Old leaks stay live.</strong> When GitGuardian retested credentials it had confirmed as valid in 2022, more than 64% were still valid in January 2026.</li>
                </ul>

                <p>Those figures are one vendor's scan data. They still show that secrets travel through everyday work tools.</p>

                <h3>A real example: a contractor's personal repository</h3>

                <p>In a postmortem titled <a href="https://www.cisa.gov/news-events/news/lessons-cisas-cyber-incident">Lessons from CISA's Cyber Incident</a> (July 9, 2026), Preston Werntz, Acting Chief Information Officer, and Brad Libbey, Acting Chief Information Security Officer at CISA, described how a contractor uploaded copies of a CISA build and deployment repository, including admin and build credentials, to a personal public GitHub account. CISA's log analysis found the leaked credentials were not used outside its environments and no customer or mission data was exposed.</p>

                <p>CISA's lessons apply to any company: keep secrets out of repositories, limit uploads to public repositories, and practice key rotation before an incident. CISA wrote that the complexity of its systems and interconnections caused its key rotation to take longer than anticipated, and encouraged others to maintain mature and well-tested key-management capabilities.</p>

                <h2>A secrets management checklist for owners and operators</h2>

                <h3>1. Build an inventory with an owner for every secret</h3>

                <p>You cannot protect credentials nobody has listed. Ask each system owner which keys, service accounts, and shared logins it depends on, including those held by vendors. OWASP recommends keeping clear documentation of secret ownership and purpose. GitGuardian frames the same gap as three questions: what non-human identities exist, who owns them, and what can they access?</p>

                <h3>2. Move secrets into a central store</h3>

                <p>OWASP recommends centralizing secrets storage to reduce sprawl and enforce consistent lifecycle, access, and auditing policies. A secrets manager is an encrypted store that hands a credential to an application when it runs. Pick one approved place, and treat passwords kept in spreadsheets, wiki pages, or chat threads as a policy violation.</p>

                <h3>3. Give each secret the least access it needs</h3>

                <p>OWASP advises limiting human and machine access with fine-grained policies scoped to the specific secrets each workload or role requires, and restricting and auditing direct human access to production secrets. It also warns that shared secrets make it hard to identify the source of a leak, so give each application and integration its own credential where you can.</p>

                <h3>4. Rotate on risk, and be able to rotate fast</h3>

                <p>OWASP says rotation frequency should follow credential privilege, exposure, and operational risk, and that rotation should happen upon suspected compromise. The CISA incident shows the second half of that advice: rotation is an operational skill. Test it on a non-critical integration so the first real run is not during an incident.</p>

                <h3>5. Scan for secrets that already escaped</h3>

                <p>OWASP suggests enabling secrets detection before code is committed, for example in the code editor or through a pre-commit hook. CISA said in its postmortem that it has since rotated all secrets and created an action plan to improve management of developer secrets and to better monitor for exposed secrets. Ask your developers, IT provider, or outside development partner whether scanning covers private repositories, and who reads the alerts.</p>

                <h3>6. Set rules for chat, tickets, and vendors</h3>

                <p>Give staff a safe way to share a credential, such as a link to the secrets manager or a password manager entry. When a vendor or contractor finishes a project, rotate the credentials they used.</p>

                <h3>7. Plan what happens when a secret leaks</h3>

                <p>Write down who revokes a leaked key, who checks logs for misuse, and who tells customers or partners if needed. OWASP says secrets should be revocable, including logging attempts to use a revoked secret. Keep that runbook next to your incident response plan.</p>

                <h2>Keep the keys where you can count them</h2>

                <p>Secrets management is unglamorous housekeeping that pays off on the day something leaks. If nobody can say how many keys your business depends on or who owns them, Yellow Coop's <a href="https://yellowcoop.com/what-we-do/">Secure work</a> includes vendor risk review and a written incident response plan, and the <a href="https://yellowcoop.com/what-we-do/">Operate work</a> includes an inventory of systems, licenses, and contracts with owners. You can get either through <a href="https://yellowcoop.com/how-we-engage/">virtual, fractional, or interim engagements</a>. <a href="https://yellowcoop.com/contact/">Start with a conversation</a> about where your credentials live today.</p>

                <h2>Sources</h2>

                <ul>
                    <li><a href="https://cheatsheetseries.owasp.org/cheatsheets/Secrets_Management_Cheat_Sheet.html">OWASP Cheat Sheet Series, <em>Secrets Management Cheat Sheet</em> (last updated December 21, 2026)</a></li>
                    <li><a href="https://blog.gitguardian.com/the-state-of-secrets-sprawl-2026/">GitGuardian, <em>The State of Secrets Sprawl 2026: AI-Service Leaks Surge 81% and 29M Secrets Hit Public GitHub</em> (March 17, 2026)</a></li>
                    <li><a href="https://www.cisa.gov/news-events/news/lessons-cisas-cyber-incident">CISA, Preston Werntz and Brad Libbey, <em>Lessons from CISA's Cyber Incident</em> (July 9, 2026)</a></li>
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
