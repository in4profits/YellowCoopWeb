<?php
$title = 'Post-Quantum Cryptography Readiness: A Long, Boring Migration, Not a Cliff — Yellow Coop';
$seo_title = 'Post-Quantum Cryptography Readiness Guide | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'Post-quantum cryptography readiness for mid-market companies: what you get free, what waits until 2030-2035, and where to start now.';
$meta_keywords = 'post-quantum cryptography readiness, PQC migration plan, harvest now decrypt later, cryptographic inventory, crypto agility, quantum-safe TLS';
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
                <div class="yc-pager"><img class="hero" src="/posts/images/post-quantum-cryptography-readiness-guide-mid-market-hero.webp" width="1280" height="720" fetchpriority="high" alt="A thin outlined padlock on the left and a padlock built from a grid of small squares on the right, joined by a dashed line with square nodes and a short yellow segment, above a dashed baseline, against a dark background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>Post-Quantum Cryptography Readiness: A Long, Boring Migration, Not a Cliff</h1>
                <p class="meta">2026-12-04 · By the Yellow Coop Team</p>

                <p>Here's the takeaway: post-quantum cryptography (PQC) is a slow, multi-year swap of the math that protects your data, not a doomsday date. Much of your web traffic is already being upgraded by your browsers and providers. Your real work is finding the old systems nobody will upgrade for you, and protecting data that needs to stay secret for a decade or more.</p>

                <h2>What's actually changing (in plain words)</h2>

                <p>Most encryption that protects logins, websites, VPNs, and software updates today relies on "public-key" math such as RSA and elliptic curves. A large enough quantum computer, which NIST and NSA call a cryptographically relevant quantum computer (CRQC), could break that math. Nobody has built one yet.</p>

                <p>NIST finalized the first three replacement standards on <a href="https://www.nist.gov/news-events/news/2024/08/nist-releases-first-3-finalized-post-quantum-encryption-standards">August 13, 2024</a>:</p>

                <ul>
                    <li><strong>FIPS 203 (ML-KEM):</strong> sets up the shared secret keys that encrypt a connection.</li>
                    <li><strong>FIPS 204 (ML-DSA) and FIPS 205 (SLH-DSA):</strong> digital signatures, the math that proves a certificate, document, or software update is genuine.</li>
                </ul>

                <p>The timeline is in NIST's transition report, <a href="https://csrc.nist.gov/pubs/ir/8547/final">NIST IR 8547, finalized October 27, 2026</a>. Quantum-vulnerable public-key algorithms are <strong>deprecated after 2030 and disallowed after 2035</strong> under NIST standards. NIST also notes that moving from a new standard to full adoption has historically taken <strong>10 to 20 years</strong>. In other words, a long project.</p>

                <h2>The part you mostly get for free: web traffic</h2>

                <p>Encrypted web traffic (TLS) is moving first, and mostly without you.</p>

                <ul>
                    <li>Google said Chrome 131 would switch its hybrid post-quantum key exchange to standardized ML-KEM (<a href="https://security.googleblog.com/2024/09/a-new-path-for-kyber-on-web.html">Google, Sep 13, 2024</a>). "Hybrid" means a connection uses the classic algorithm and ML-KEM together, so it stays safe as long as either one holds.</li>
                    <li>Apple says iOS 26, iPadOS 26, macOS Tahoe 26, and visionOS 26 automatically offer the hybrid X25519MLKEM768 key exchange to servers that support it (<a href="https://support.apple.com/en-us/122756">Apple Support</a>).</li>
                    <li>Cloudflare reported that by late October 2025, most human-initiated traffic through its network used post-quantum encryption (<a href="https://blog.cloudflare.com/pq-2025/">Cloudflare, Oct 28, 2025</a>). That's the vendor's own measurement of its own network, but it shows the direction.</li>
                </ul>

                <p>If your website sits behind a major CDN or cloud load balancer, you may already have this. Ask your provider and confirm. Don't assume.</p>

                <h2>The part that comes later: signatures and certificates</h2>

                <p>Swapping the math behind certificates and code signing is harder. Every party that checks a signature has to understand the new one. NIST IR 8547 says signatures aren't exposed to the "harvest now" problem below, but the move is still urgent because it takes longer, is more complex, and needs more parties to coordinate.</p>

                <p>NSA's <a href="https://media.defense.gov/2025/May/30/2003728741/-1/-1/0/CSA_CNSA_2.0_ALGORITHMS.PDF">CNSA 2.0 advisory (Sep 2022)</a> gives a useful preview. It covers U.S. National Security Systems, not your company, but vendors that sell to government build to it:</p>

                <ul>
                    <li>Web browsers, servers, and cloud services: use CNSA 2.0 exclusively by 2033.</li>
                    <li>Traditional networking gear such as VPNs and routers: exclusively by 2030.</li>
                    <li>Operating systems: exclusively by 2033.</li>
                    <li>Niche equipment, including constrained devices: exclusively by 2033.</li>
                    <li>Custom applications and legacy equipment: <strong>update or replace by 2033.</strong></li>
                </ul>

                <p>That last line is where mid-market pain lives.</p>

                <h2>Where the real work is: long-lived gear and hard-coded crypto</h2>

                <p>Phones and browsers update every few weeks. A packaging line controller, building management system, badge reader, or medical device may run for 15 years. So might a custom app written in 2012, or a vendor product with encryption hard-wired into its firmware.</p>

                <p>NIST IR 8547 says systems that can't support PQC should be <strong>identified and prioritized for replacement or decommissioning</strong>. The joint <a href="https://www.cisa.gov/resources-tools/resources/quantum-readiness-migration-post-quantum-cryptography">CISA/NSA/NIST factsheet (Aug 21, 2023)</a> warns that organizations are often unaware how much their products and services depend on public-key cryptography. That makes this a procurement problem as much as a technical one. The device you buy in 2027 may still be on your floor in 2040.</p>

                <h2>The urgent part: harvest now, decrypt later</h2>

                <p>The one piece that can't wait is called "harvest now, decrypt later." An attacker copies encrypted data today and decrypts it once quantum computers arrive. NIST names this threat directly and points to data with long-term sensitivity, such as medical records, as the priority.</p>

                <p>Ask a simple question: <strong>what data of ours would still hurt if read in 2035?</strong> Think health records, long-term contracts, intellectual property, M&amp;A files, and employee identity data. Those flows go first.</p>

                <h2>A practical PQC readiness playbook</h2>

                <ol>
                    <li><strong>Build a cryptographic inventory.</strong> List where encryption and signatures are used: websites, VPNs, email, file transfer, code signing, backups, OT and IoT devices, and in-house apps. CISA, NSA, and NIST all put this first.</li>
                    <li><strong>Ask vendors for their quantum-readiness roadmap.</strong> The factsheet tells organizations to engage vendors on this. Add a PQC question to renewals and RFPs: what's supported now, what's planned, and when.</li>
                    <li><strong>Turn on hybrid TLS where it's easy.</strong> Confirm your CDN, load balancers, and web servers support hybrid ML-KEM, and keep classic fallbacks for older clients.</li>
                    <li><strong>Design for crypto agility.</strong> That means the ability to swap algorithms through configuration or an update, not a rewrite. NIST IR 8547 calls for building long-term cryptographic agility into infrastructure.</li>
                    <li><strong>Protect long-lived sensitive data first.</strong> Prioritize the flows that carry data with a long shelf life.</li>
                    <li><strong>Flag replace-or-retire systems.</strong> Anything that can't be updated goes on the lifecycle plan now, so it's budgeted rather than an emergency.</li>
                </ol>

                <h2>The bottom line</h2>

                <p>PQC readiness is closer to retiring an old operating system than to Y2K. Start the inventory, make vendors show their roadmaps, and protect data that has to stay secret for a long time. The rest can follow the 2030–2035 schedule.</p>

                <p>If you'd like help building the inventory and vendor questions into your security program, Yellow Coop's <a href="https://yellowcoop.com/what-we-do/">fractional CIO, CTO, and CISO work</a> covers vendor risk reviews and risk-based priorities for what gets fixed first. <a href="https://yellowcoop.com/contact/">Start with a conversation</a>.</p>

                <h2>Sources</h2>
                <ol>
                    <li><a href="https://csrc.nist.gov/pubs/ir/8547/final">NIST IR 8547 (final), Transition to Post-Quantum Cryptography Standards (Oct 27, 2026)</a></li>
                    <li><a href="https://www.nist.gov/news-events/news/2024/08/nist-releases-first-3-finalized-post-quantum-encryption-standards">NIST, first three finalized PQC standards (FIPS 203/204/205) (Aug 13, 2024)</a></li>
                    <li><a href="https://media.defense.gov/2025/May/30/2003728741/-1/-1/0/CSA_CNSA_2.0_ALGORITHMS.PDF">NSA, CNSA 2.0 advisory (PP-22-1338) (Sep 2022)</a></li>
                    <li><a href="https://www.cisa.gov/resources-tools/resources/quantum-readiness-migration-post-quantum-cryptography">CISA/NSA/NIST, Quantum-Readiness factsheet (Aug 21, 2023)</a></li>
                    <li><a href="https://security.googleblog.com/2024/09/a-new-path-for-kyber-on-web.html">Google Online Security Blog, A new path for Kyber on the web (Sep 13, 2024)</a></li>
                    <li><a href="https://support.apple.com/en-us/122756">Apple Support, Prepare your network for quantum-secure encryption in TLS</a></li>
                    <li><a href="https://blog.cloudflare.com/pq-2025/">Cloudflare Blog, State of the post-quantum Internet in 2025 (Oct 28, 2025)</a></li>
                </ol>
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
