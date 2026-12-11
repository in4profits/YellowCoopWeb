<?php
$title = 'How to Get an AI Pilot Approved by IT: The One-Page Request That Earns a Yes — Yellow Coop';
$seo_title = 'How to Get an AI Pilot Approved by IT | Yellow Coop';
$year_start = 2025;
$year_end = 2026;
$email = 'info@yellowcoop.com';
$newsletter = 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw';
$meta_description = 'AI pilots stall in IT review when they ask for too much access. Use this one-page request on data, permissions, and logging to get a faster, safer yes.';
$meta_keywords = 'AI pilot approval, AI security review, AI tool request, generative AI risk, excessive agency';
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
                <div class="yc-pager"><img class="hero" src="/posts/images/ai-pilot-approval-it-security-review-hero.webp" width="1280" height="720" fetchpriority="high" alt="A thin outlined grey page with short horizontal lines on the left, a thin line running right through a small outlined square gate to a dashed outlined rounded sandbox area holding a warm yellow circle with a yellow check mark, against a dark background"><?php include __DIR__ . '/../includes/post-pager.php'; ?></div>
                <h1>How to Get an AI Pilot Approved by IT: The One-Page Request That Earns a Yes</h1>
                <p class="meta">2026-12-11 · By the Yellow Coop Team</p>

                <p>The takeaway: IT teams block AI pilots that ask for everything on day one. Send them a one-page request that limits the data, the permissions, and the time, and shows how they can watch what the tool does. A smaller, visible pilot gets approved faster and teaches you more.</p>

                <h2>Why IT says no</h2>

                <p>Picture your IT lead's week. If an AI pilot leaks customer data, breaks a production system, or leaves behind a tool nobody can support, the business won't blame the department that asked for it. IT gets the call.</p>

                <p>Security researchers have a name for the riskiest kind of pilot. The OWASP Top 10 for LLM Applications lists "Excessive Agency" as one of its 2025 risks: an AI system that can take damaging actions because someone gave it too much functionality, too many permissions, or too much autonomy (<a href="https://genai.owasp.org/llmrisk/llm062025-excessive-agency/">OWASP LLM06:2025</a>, Nov 17, 2024). OWASP's example fits most SaaS add-ons: a team needs the AI to read documents, but the plugin they choose can also modify and delete them.</p>

                <p>A request that says "connect it to everyone's email and drive" gives your IT team that exact scenario to worry about. Answer their questions before they ask.</p>

                <h2>The one-page AI pilot request</h2>

                <h3>1. The job</h3>

                <p>Name one workflow, one business owner, and one way to measure success. "Draft first responses to tier-1 support tickets for the service team; owner is the support manager; we'll compare handle time and rework before and after." Vague pilots ("explore AI for sales") get vague answers.</p>

                <h3>2. The data</h3>

                <p>List what goes in and what stays out. Customer names but not payment details? Contracts but not HR files? Say which data classification each source carries, and confirm what the vendor does with prompts and outputs: retention, training use, and where it stores them. NIST's Generative AI Profile treats data privacy and information security as risks generative AI can make worse, so expect IT to ask (<a href="https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.600-1.pdf">NIST AI 600-1</a>, July 2024).</p>

                <h3>3. The permissions</h3>

                <p>Ask for the least access that does the job. Read-only beats read-write. One shared mailbox or folder beats the whole tenant. A test account beats a person's real login. If the tool can send, delete, pay, or change records, say who approves each of those actions. The joint NSA, CISA, and partner guidance on deploying AI calls for strong access controls and a human in the loop where needed (<a href="https://media.defense.gov/2024/Apr/15/2003439257/-1/-1/0/CSI-DEPLOYING-AI-SYSTEMS-SECURELY.PDF">Deploying AI Systems Securely</a>, Apr 15, 2024).</p>

                <h3>4. The visibility</h3>

                <p>IT trusts what IT can see. Point to the admin console, the audit log, and the list of users. The same NSA and CISA guidance recommends logging and monitoring the system's behavior, inputs, and outputs so someone can spot abnormal activity. If the tool has no admin view or log export, put that in the request as a known gap, because IT will find it anyway.</p>

                <h3>5. The boundaries</h3>

                <p>Set a time box (a fixed number of weeks you choose), a user cap, and a sandbox or test environment if the vendor offers one. Add a kill switch: who can turn it off, and how fast.</p>

                <h3>6. The exit</h3>

                <p>Say what happens when the pilot ends, whether it succeeds or fails. Who deletes the accounts, and how do you confirm the vendor deleted your data? A pilot with a planned ending is easier to approve than one that quietly becomes production.</p>

                <h2>When IT still says no</h2>

                <p>Ask which line item failed, then trade scope for approval: fewer users, less data, read-only access, or a different vendor with an audit log. Keep the conversation on specific controls. "We can't approve this" usually means "we can't see or limit this yet," and you can often fix that.</p>

                <p>Ask for something back, too: a named approver and a target turnaround time. The UK NCSC and CISA guidelines on secure AI development urge everyone from developers to managers and risk owners to read them, so this is a shared job (<a href="https://www.ncsc.gov.uk/collection/guidelines-secure-ai-system-development">Guidelines for secure AI system development</a>, Nov 27, 2023).</p>

                <h2>Bottom line</h2>

                <p>Your IT team wants the same thing you want: AI that works and doesn't blow up. Give them a scoped, visible pilot and you turn a gatekeeper into a co-owner. Yellow Coop's Secure work includes an AI use policy that spells out which tools, which data, and who approves, and the Innovate work covers deciding where AI earns its cost. When an AI rollout needs someone to own it, Yellow Coop's Fractional Shared seat can step in. <a href="https://yellowcoop.com/contact/">Start with a conversation</a>.</p>

                <h2>Sources</h2>
                <ul>
                    <li><a href="https://genai.owasp.org/resource/owasp-top-10-for-llm-applications-2025/">OWASP Gen AI Security Project, OWASP Top 10 for LLM Applications 2025, Nov 17, 2024</a></li>
                    <li><a href="https://genai.owasp.org/llmrisk/llm062025-excessive-agency/">OWASP Gen AI Security Project, LLM06:2025 Excessive Agency (part of the 2025 Top 10, Nov 17, 2024)</a></li>
                    <li><a href="https://media.defense.gov/2024/Apr/15/2003439257/-1/-1/0/CSI-DEPLOYING-AI-SYSTEMS-SECURELY.PDF">NSA AISC, CISA, FBI, ACSC, CCCS, NCSC-NZ, NCSC-UK, Deploying AI Systems Securely (joint Cybersecurity Information Sheet), Apr 15, 2024</a></li>
                    <li><a href="https://www.ncsc.gov.uk/collection/guidelines-secure-ai-system-development">NCSC-UK, CISA and partners, Guidelines for secure AI system development, Nov 27, 2023</a></li>
                    <li><a href="https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.600-1.pdf">NIST, AI 600-1, Artificial Intelligence Risk Management Framework: Generative Artificial Intelligence Profile, July 2024</a></li>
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
