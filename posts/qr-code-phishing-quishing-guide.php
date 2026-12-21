<?php
$title = 'QR Code Phishing: How to Protect Your Team From Quishing Emails and Fake Codes — Yellow Coop';
$seo_title = 'QR Code Phishing: Protect Your Team From Quishing | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'QR code phishing moves the click from email to a phone. Learn how quishing works and the checks that help your team spot fake codes before signing in.';
$meta_keywords = 'QR code phishing, quishing, QR code scams, phishing-resistant MFA, mobile phishing';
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
                <div class="yc-pager"><img class="hero" src="/posts/images/qr-code-phishing-quishing-guide-hero.webp" width="1280" height="720" fetchpriority="high" alt="A stylized QR code made of abstract slate-gray blocks with warm yellow corner brackets in the center, a thin slate outline of a blank smartphone on the left, and an amber warning triangle on the right, against a dark navy background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>QR Code Phishing: How to Protect Your Team From Quishing Emails and Fake Codes</h1>
                <p class="meta">2026-12-21 · By the Yellow Coop Team</p>

                <p>QR code phishing, often called quishing, hides a malicious web link inside a QR code, the square barcode a phone camera reads. The trick works because the scan moves from a protected work computer to a phone, where email filters and company security tools may not follow. Protect your team by treating QR codes in email as suspicious, checking the web address before signing in, and using phishing-resistant multi-factor authentication (MFA) on important accounts.</p>

                <h2>How a QR code becomes a phishing lure</h2>

                <p>The FBI's <a href="https://www.fbi.gov/investigate/cyber/alerts/2022/cybercriminals-tampering-with-qr-codes-to-steal-victim-funds">January 18, 2022 public service announcement</a> explains that criminals tamper with both digital and physical QR codes to replace legitimate codes with malicious ones. The victim lands on a site that asks for login and financial information.</p>

                <p>Ireland's National Cyber Security Centre describes two main routes in its <a href="https://ncsc.gov.ie/pdfs/Quick_Guide_QR_Code_Phishing_Scams.pdf">Quick Guide: QR Code Phishing &amp; Scams</a> (January 2025; exact day not stated): phishing emails that carry a QR code in an attached document or image, and scam codes placed over legitimate ones in busy places such as restaurants, parking payment points, and public posters.</p>

                <h2>Why email QR codes slip past defenses</h2>

                <p>The UK's National Cyber Security Centre (NCSC) laid out three reasons in <a href="https://www.ncsc.gov.uk/blog-post/qr-codes-whats-real-risk">QR Codes: what's the real risk?</a> (February 8, 2024):</p>

                <ol>
                    <li>Most people are suspicious of dubious links and shortened links in email, so criminals use QR codes to disguise the link.</li>
                    <li>Some security tools built to detect phishing emails do not scan images, so a QR code can slip through.</li>
                    <li>Users are more likely to scan with a personal phone, which may lack the security protections of an employer-provided computer.</li>
                </ol>

                <p>The FBI made a similar point in its January 8, 2026 FLASH alert, <a href="https://www.ic3.gov/CSA/2026/260108.pdf">North Korean Kimsuky Actors Leverage Malicious QR Codes in Spearphishing Campaigns Targeting U.S. Entities</a>. It describes quishing as a technique that pushes victims from their corporate endpoint to a mobile device, bypassing traditional email security controls, and says QR images commonly arrive as email attachments or embedded graphics, evading URL inspection, rewriting, and sandboxing.</p>

                <h3>What the FBI saw in targeted attacks</h3>

                <p>The same FLASH alert describes 2025 emails aimed at think tanks, academic institutions, and government entities. In one June 2025 case, a strategic advisory firm received an invitation to a non-existent conference with a QR code that led to a registration page, and the registration button took visitors to a fake Google account login page. The FBI says quishing operations frequently end with session token theft and replay, which can let attackers bypass MFA and hijack cloud identities. A session token is the digital pass a site gives your browser after you sign in, so a stolen token can let an attacker skip the login step.</p>

                <h2>A QR code phishing checklist for owners and operators</h2>

                <h3>1. Make "a QR code in an email" a warning sign</h3>

                <p>The UK NCSC says it is seeing an increase in quishing attacks and advises caution when an email asks you to scan a QR code. Tell staff that routine company business, such as password resets, shared documents, and invoices, should arrive as normal links or messages inside systems they already use. If an email says a payment failed and can be completed only through a QR code, the FBI's 2022 announcement says to call the company using a number from a trusted site.</p>

                <h3>2. Check the address before typing anything</h3>

                <p>The FBI advises checking the URL after scanning to make sure it is the intended site, and watching for a domain name that looks similar but has typos or a misplaced letter. Its 2022 announcement also says to practice caution when entering login, personal, or financial information on a site reached from a QR code.</p>

                <h3>3. Verify the sender another way</h3>

                <p>The FBI's 2026 recommendations tell organizations to advise staff to verify QR code sources through secondary means, such as contacting the sender directly, especially before entering login credentials or downloading files. Use contact details you already have.</p>

                <h3>4. Watch the physical codes your business displays</h3>

                <p>If your company puts QR codes on tables, invoices, parking signs, or posters, check them on a schedule. The FBI's 2022 tips say to make sure a physical code has not been tampered with, such as by a sticker placed on top of the original code.</p>

                <h3>5. Use the phone's built-in scanner</h3>

                <p>The UK NCSC recommends using the QR scanner that comes with the phone, and avoiding an app downloaded from an app store. The FBI's 2022 announcement gives the same advice, noting that a scanner app increases the risk of downloading malware.</p>

                <h3>6. Put phishing-resistant MFA on important accounts</h3>

                <p>The FBI's 2026 recommendations include requiring phishing-resistant MFA for all remote access and sensitive systems. Phishing-resistant MFA, such as a passkey or security key, ties the login to the legitimate website.</p>

                <h3>7. Give staff a way to report, and watch what happens after a scan</h3>

                <p>The FBI recommends establishing clear protocols for reporting suspicious QR codes or related phishing attempts, and logging and monitoring credential entry and network activity following QR code scans to identify anomalies. A prompt report gives your IT provider time to reset passwords and review sign-in logs.</p>

                <h3>8. Include QR codes in security training</h3>

                <p>The FBI recommends educating employees on the risks of scanning unsolicited QR codes from any source, including email, letters, flyers, and packaging.</p>

                <h2>Build the habit of checking</h2>

                <p>Most QR codes are harmless. The risk shows up when a code asks for a password or payment and nobody checks where it leads. If you want help reviewing how your company handles account security and incident reporting, Yellow Coop's <a href="https://yellowcoop.com/what-we-do/">Secure work</a> includes a written incident response plan and a tabletop exercise with leadership, delivered through <a href="https://yellowcoop.com/how-we-engage/">virtual, fractional, or interim engagements</a>. <a href="https://yellowcoop.com/contact/">Book a 30-minute call</a> to talk through where your team is exposed.</p>

                <h2>Sources</h2>

                <ul>
                    <li><a href="https://www.fbi.gov/investigate/cyber/alerts/2022/cybercriminals-tampering-with-qr-codes-to-steal-victim-funds">FBI, <em>Cybercriminals Tampering with QR Codes to Steal Victim Funds</em>, Alert I-011822-PSA (January 18, 2022)</a></li>
                    <li><a href="https://ncsc.gov.ie/pdfs/Quick_Guide_QR_Code_Phishing_Scams.pdf">National Cyber Security Centre (Ireland), <em>Quick Guide: QR Code Phishing &amp; Scams</em> (January 2025; exact day not stated)</a></li>
                    <li><a href="https://www.ncsc.gov.uk/blog-post/qr-codes-whats-real-risk">National Cyber Security Centre (UK), <em>QR Codes: what's the real risk?</em> (February 8, 2024)</a></li>
                    <li><a href="https://www.ic3.gov/CSA/2026/260108.pdf">FBI, <em>North Korean Kimsuky Actors Leverage Malicious QR Codes in Spearphishing Campaigns Targeting U.S. Entities</em>, FLASH AC-000001-MW (January 8, 2026)</a></li>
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
