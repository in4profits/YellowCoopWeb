<?php
// Site-wide settings. Edit values here, not in individual pages.
$site = [
    'name'       => 'Yellow Coop',
    'tagline'    => 'Cooperate · Create · Grow',
    'url'        => 'https://yellowcoop.com',
    'email'      => 'info@yellowcoop.com',
    // Business phone: display text and the E.164 form used in tel: links and JSON-LD.
    'phone'      => '(864) 670-5322',
    'phone_e164' => '+18646705322',
    'phone_ld'   => '+1-864-670-5322',
    'newsletter' => 'https://4393au.share-na2.hsforms.com/27zXzNBOAQ9OzMK-Nck6Hxw',
    'year_start' => 2025,
    // HubSpot Meetings link. Leave '' until it exists; buttons then go to /contact/.
    'booking_url' => '',
    // HubSpot contact form embed. Fill all three to show the form on /contact/.
    'hs_region'   => 'na2',
    'hs_portal'   => '',
    'hs_form'     => '',
    // HubSpot account (hub) ID for the site tracking code. '' turns tracking off.
    'hs_hub_id'   => '247327734',
    // X (Twitter) handle without the @, added to share posts as "via @handle". '' leaves it off.
    'x_handle'    => 'YellowCoop',
    // Social profiles shown in the footer and contact page, and listed for Google (sameAs).
    // Leave a URL '' to hide it. Only list accounts that post at least weekly.
    'socials'     => [
        'x'        => 'https://x.com/YellowCoop',
        'linkedin' => 'https://www.linkedin.com/company/yellow-coop-llc',
    ],
];

// Top nav. A group with 'children' renders a dropdown; its own href is the clickable parent label.
// A page's $active key (see $active in each page) marks its child link and its parent group.
$nav = [
    ['label' => 'Services', 'href' => '/services/', 'children' => [
        'what-we-do'   => ['What We Do', '/what-we-do/'],
        'services'     => ['Services', '/services/'],
        'ai-solutions' => ['AI Solutions', '/ai-solutions/'],
        'program-management' => ['Program Management', '/program-management/'],
        'roles'        => ['CIO · CTO · CISO', '/cio-vs-cto-vs-ciso/'],
    ]],
    ['key' => 'how-we-engage', 'label' => 'How We Engage', 'href' => '/how-we-engage/'],
    ['key' => 'insights', 'label' => 'Insights', 'href' => '/blog.php'],
    ['label' => 'About', 'href' => '/about/', 'children' => [
        'about'        => ['About', '/about/'],
        'track-record' => ['Track Record', '/track-record/'],
    ]],
];

// Pillar for posts published before $pillar was added to the post template.
$legacy_pillars = [
    'agent-sprawl-ops-governance-control-plane'          => 'Operate',
    'dreamforce-2026-koa-aiforce-enterprise-ai-interfaces' => 'Innovate',
    'ai-software-factory-funding-mid-market-founders'    => 'Innovate',
    'continuous-compliance-agent-era-soc2'               => 'Secure',
    'ai-agent-production-failures-observability'         => 'Operate',
    'plugin4shell-ai-coding-agent-security'              => 'Secure',
    'ai-agent-containment-founder-checklist'             => 'Secure',
    'silent-agent-failures-production-control-plane'     => 'Operate',
    'ai-cloud-compute-founder-buy-strategy'              => 'Innovate',
    'genai-data-loss-prevention-founder-checklist'       => 'Secure',
    'ai-model-price-wars-founder-ops-checklist'          => 'Operate',
    'continuous-ai-red-teaming-security-baseline'        => 'Secure',
    'ai-regulation-fragmentation-founder-compliance-plan' => 'Secure',
    'process-knowledge-map-before-ai-agents-scale'       => 'Operate',
];

// Loads HubSpot tracking once, only on the first user interaction (no idle fallback: Lighthouse
// still counted it), so its ~1.6 s of main-thread work stays off the initial load.
function hubspot_tracking($site) {
    if (($site['hs_hub_id'] ?? '') === '') return '';
    $src = 'https://js-' . $site['hs_region'] . '.hs-scripts.com/' . $site['hs_hub_id'] . '.js';
    return '<script>(function(){var d=document,l=0,E=["scroll","pointerdown","click","keydown","touchstart"];function go(){if(l)return;l=1;E.forEach(function(t){removeEventListener(t,go)});var s=d.createElement("script");s.id="hs-script-loader";s.async=1;s.src=' . json_encode($src, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';d.head.appendChild(s)}E.forEach(function(t){addEventListener(t,go,{passive:true,once:true})});})()</script>';
}

// Organization structured data, shared by site pages and posts. Brand-level only:
// no Person, founder, employee or credential properties.
function org_schema($site) {
    return [
        '@type' => ['Organization', 'ProfessionalService'],
        '@id' => $site['url'] . '/#org',
        'name' => 'Yellow Coop',
        'legalName' => 'Yellow Coop LLC',
        'url' => $site['url'] . '/',
        'logo' => [
            '@type' => 'ImageObject',
            'url' => $site['url'] . '/assets/yellow-coop-logo-512.png',
            'width' => 512,
            'height' => 512,
        ],
        'image' => $site['url'] . '/assets/cio-cto-ciso-og-light.png',
        'email' => $site['email'],
        'telephone' => $site['phone_ld'],
        'slogan' => 'Cooperate · Create · Grow',
        'description' => 'Virtual, fractional, and interim CIO, CTO, and CISO leadership for companies that need a technology executive but not a full-time hire.',
        'areaServed' => 'US',
        'sameAs' => array_values(array_filter($site['socials'] ?? [])),
        'knowsAbout' => ['Fractional CIO', 'Fractional CTO', 'Fractional CISO', 'Virtual CIO', 'Interim CIO', 'IT strategy', 'Cybersecurity', 'AI adoption', 'AI solutions', 'ISO 27001', 'TISAX', 'Multi-factor authentication', 'IT merger integration', 'Logistics technology', 'Disaster recovery planning', 'Program management', 'Agile delivery', 'SAFe'],
    ];
}

// "Share on X" link for a page on this site. $path is site-relative, e.g. /posts/slug.php
function x_share_href($site, $text, $path) {
    $q = ['text' => $text, 'url' => $site['url'] . $path];
    if (($site['x_handle'] ?? '') !== '') $q['via'] = $site['x_handle'];
    return 'https://x.com/intent/post?' . http_build_query($q, '', '&', PHP_QUERY_RFC3986);
}

function x_icon($size = 14) {
    return '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.8-6.3L6.4 22H3.3l7.3-8.3L1 2h6.3l4.4 5.8L18.9 2Zm-1.1 18h1.7L6.3 3.9H4.5L17.8 20Z"/></svg>';
}

// Icon links for the accounts set in $site['socials']. Returns '' when none are set.
function social_links($site, $size = 18) {
    $labels = ['x' => 'Yellow Coop on X', 'linkedin' => 'Yellow Coop on LinkedIn'];
    $icons = [
        'x' => '<path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.8-6.3L6.4 22H3.3l7.3-8.3L1 2h6.3l4.4 5.8L18.9 2Zm-1.1 18h1.7L6.3 3.9H4.5L17.8 20Z"/>',
        'linkedin' => '<path d="M4.98 3.5A2.5 2.5 0 1 1 5 8.5a2.5 2.5 0 0 1-.02-5ZM3 9.75h4v11.5H3V9.75Zm6.5 0h3.84v1.57h.05c.53-1.01 1.84-2.07 3.8-2.07 4.06 0 4.81 2.67 4.81 6.15v5.85h-4v-5.19c0-1.24-.02-2.83-1.72-2.83-1.73 0-2 1.35-2 2.74v5.28h-4V9.75Z"/>',
    ];
    $out = '';
    foreach (($site['socials'] ?? []) as $k => $url) {
        if ($url === '' || !isset($icons[$k])) continue;
        $out .= '<a href="' . e($url) . '" target="_blank" rel="noopener me" aria-label="' . e($labels[$k]) . '" title="' . e($labels[$k]) . '">'
              . '<svg width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" fill="currentColor">' . $icons[$k] . '</svg></a>';
    }
    return $out;
}

// Tap-to-call link for the business phone, e.g. <a href="tel:+18646705322">(864) 670-5322</a>.
function phone_link($site) {
    return '<a href="tel:' . e($site['phone_e164']) . '">' . e($site['phone']) . '</a>';
}

function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

function booking_href($site) {
    return $site['booking_url'] !== '' ? $site['booking_url'] : '/contact/';
}

// External booking page opens in a new tab so the visitor keeps yellowcoop.com open.
function booking_attrs($site) {
    return $site['booking_url'] !== '' ? ' target="_blank" rel="noopener" title="Opens the scheduler in a new window"' : '';
}

// Reads posts/*.php without executing them. Order follows sitemap.xml (newest first),
// then date for any post not yet in the sitemap.
function load_posts($root) {
    global $legacy_pillars;
    $order = [];
    $sm = @file_get_contents($root . '/sitemap.xml');
    if ($sm && preg_match_all('#/posts/([a-z0-9-]+)\.php#', $sm, $m)) {
        foreach ($m[1] as $i => $slug) { if (!isset($order[$slug])) $order[$slug] = $i; }
    }
    $posts = [];
    foreach (glob($root . '/posts/*.php') as $file) {
        $slug = basename($file, '.php');
        $src = file_get_contents($file);
        $title = preg_match("#\\\$title\s*=\s*'((?:[^'\\\\]|\\\\.)*)'#", $src, $t) ? stripslashes($t[1]) : $slug;
        $title = preg_replace('/\s+[—-]\s+Yellow Coop$/u', '', $title);
        $desc = preg_match("#\\\$meta_description\s*=\s*'((?:[^'\\\\]|\\\\.)*)'#", $src, $d) ? stripslashes($d[1]) : '';
        $kw = preg_match("#\\\$meta_keywords\s*=\s*'((?:[^'\\\\]|\\\\.)*)'#", $src, $k) ? stripslashes($k[1]) : '';
        $date = preg_match('#<p class="meta">\s*([0-9]{4}-[0-9]{2}-[0-9]{2})#', $src, $dt) ? $dt[1] : '';
        if (preg_match("#\\\$pillar\s*=\s*'(Operate|Secure|Innovate)'#", $src, $p)) { $pillar = $p[1]; }
        else { $pillar = $legacy_pillars[$slug] ?? 'Operate'; }
        $img = '/posts/images/' . $slug . '-hero.webp';
        if (!file_exists($root . $img)) { $img = '/posts/images/' . $slug . '-hero.png'; }
        $posts[] = [
            'slug' => $slug, 'title' => $title, 'desc' => $desc, 'date' => $date, 'pillar' => $pillar, 'keywords' => $kw,
            'url' => '/posts/' . $slug . '.php',
            'img' => file_exists($root . $img) ? $img : '',
            'rank' => $order[$slug] ?? -1,
        ];
    }
    usort($posts, function ($a, $b) {
        if ($a['rank'] === -1 || $b['rank'] === -1) {
            if ($a['rank'] === $b['rank']) return strcmp($b['date'], $a['date']);
            // Posts missing from the sitemap sort by date against the rest.
            $c = strcmp($b['date'], $a['date']);
            return $c !== 0 ? $c : ($a['rank'] === -1 ? -1 : 1);
        }
        return $a['rank'] <=> $b['rank'];
    });
    return $posts;
}

// Topic words for a post: meta keywords, slug, and title, minus filler words.
function post_topic_words($p) {
    static $stop = ['a','an','and','are','as','at','be','by','do','for','from','how','in','into','is','it','its','of','on','or','that','the','to','vs','what','when','who','why','with','you','your','guide','checklist','playbook','plan','mid','market','founder','plain','english','step','steps','company','companies','business','team','teams','yellow','coop','new','first','best','need','one','before','after','decision','owner','operator','leader','leadership','strategy','fractional','cto','cio','ciso','can','should','does','not','which','will','real','work'];
    $text = strtolower($p['keywords'] . ' ' . str_replace('-', ' ', $p['slug']) . ' ' . $p['title']);
    $words = [];
    foreach (preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY) as $w) {
        if (strlen($w) > 3 && substr($w, -1) === 's' && substr($w, -2) !== 'ss') $w = substr($w, 0, -1);
        if (strlen($w) < 2 || ctype_digit($w) || in_array($w, $stop, true)) continue;
        $words[$w] = true;
    }
    return $words;
}

// Related posts: same pillar, ranked by shared topic words (rarer words count more),
// ties broken by newest. Short lists are filled with the newest posts in the pillar.
function related_posts($all, $me, $n = 3) {
    $words = [];
    $df = [];
    foreach ($all as $p) {
        $words[$p['slug']] = post_topic_words($p);
        foreach ($words[$p['slug']] as $w => $_) $df[$w] = ($df[$w] ?? 0) + 1;
    }
    $total = count($all);
    $mine = $words[$me['slug']] ?? [];
    $scored = [];
    foreach ($all as $i => $p) {
        if ($p['slug'] === $me['slug'] || $p['pillar'] !== $me['pillar']) continue;
        $score = 0.0;
        foreach ($words[$p['slug']] as $w => $_) { if (isset($mine[$w])) $score += log($total / $df[$w]); }
        $scored[] = [$score, $i, $p];
    }
    usort($scored, function ($a, $b) { return $b[0] <=> $a[0] ?: $a[1] <=> $b[1]; });
    $out = [];
    foreach ($scored as [$score, $i, $p]) { if (count($out) < $n && $score >= 1.5) $out[$p['slug']] = $p; }
    foreach ($all as $p) {
        if (count($out) >= $n) break;
        if ($p['slug'] !== $me['slug'] && $p['pillar'] === $me['pillar'] && !isset($out[$p['slug']])) $out[$p['slug']] = $p;
    }
    return array_values($out);
}

// Explainer videos: files live in /assets/video/. Each has a watch page at /videos/<slug>/.
// Fields: name, description, ISO duration, caption label, uploadDate, slug, page it is embedded on, page label, watch-page summary.
function yc_videos() {
    return [
        1 => ['What Yellow Coop does: Operate, Secure, Innovate', 'One technology seat covers Operate (CIO), Secure (CISO), and Innovate (CTO) work, run through Assess, Roadmap, and Lead.', 'PT58S', '58 sec', '2026-12-13T12:46:16-05:00', 'what-yellow-coop-does', '/', 'the Yellow Coop home page', 'A short overview of how one technology seat covers three jobs: Operate (CIO work), Secure (CISO work), and Innovate (CTO work). It then walks through how an engagement runs, from Assess to Roadmap to Lead.'],
        2 => ['CIO vs CTO vs CISO: who owns what', 'Everyday problems matched to the CIO, CTO, or CISO who owns them, where the roles overlap, and which seat a company needs first.', 'PT58S', '58 sec', '2026-12-13T12:46:16-05:00', 'cio-vs-cto-vs-ciso', '/cio-vs-cto-vs-ciso/', 'the CIO vs CTO vs CISO page', 'Which everyday problems belong to the CIO, the CISO, and the CTO, where the three roles overlap, and how one leader can hold all three seats.'],
        3 => ['Virtual, Fractional, or Interim: sizing leadership to the job', 'Three levels of commitment, from 1 to 4 hours a week to full-time for a fixed term, and how to move between them as the business changes.', 'PT51S', '51 sec', '2026-12-13T12:46:16-05:00', 'how-we-engage', '/how-we-engage/', 'the How We Engage page', 'The three levels of commitment: Virtual advisory at 1 to 4 hours a week, Fractional at 1 to 4 days a week, and Interim, full-time for a fixed term. It also covers moving between levels and the written handoff at the end.'],
        4 => ['Practical AI without the risk', 'How unmanaged AI use at work becomes a governed set of tools, data rules, and approval gates, delivered in phases.', 'PT58S', '58 sec', '2026-12-13T12:46:16-05:00', 'practical-ai-without-the-risk', '/ai-solutions/', 'the AI Solutions page', 'How unmanaged AI use at work becomes a governed setup: an AI use policy, one real workflow, named data owners, human approval gates, and delivery in phases tied to hours saved.'],
        5 => ['Three ways to start', 'Three ways to start with Yellow Coop without a full-time hire: an AI Readiness and Security Review, an Advisory retainer, or a half-day team AI workshop.', 'PT51S', '51 sec', '2026-12-13T12:46:16-05:00', 'three-ways-to-start', '/services/', 'the Services page', 'Three ways to start without a full-time hire: a two-day AI Readiness and Security Review, an Advisory retainer, or a half-day team AI workshop. Each begins with a 30-minute call.'],
        6 => ['Distributed, still in sync', 'How distributed teams across time zones stay in sync: one Agile cadence, one shared board with clean handoffs, visible cloud and CI/CD status, and one status report to leadership on a fixed schedule.', 'PT56S', '56 sec', '2026-12-23T11:48:00-05:00', 'distributed-still-in-sync', '/program-management/', 'the Program Management page', 'How distributed teams across time zones stay in sync: one Agile cadence, one shared board with clean handoffs, visible cloud and CI/CD status, and one status report to leadership on a fixed schedule.'],
    ];
}

// VideoObject JSON-LD for video $n. $watch adds the watch page URL.
function yc_video_ld($n, $watch = false) {
    global $site;
    $v = yc_videos();
    if (!isset($v[$n])) return [];
    [$name, $desc, $iso, $len, $uploaded, $slug] = $v[$n];
    $base = '/assets/video/yc-v' . $n . '-r1';
    $ld = [
        '@context' => 'https://schema.org', '@type' => 'VideoObject',
        'name' => $name, 'description' => $desc,
        'thumbnailUrl' => $site['url'] . $base . '-poster.webp',
        'contentUrl' => $site['url'] . $base . '-web-16x9.mp4',
        'uploadDate' => $uploaded, 'duration' => $iso,
        'publisher' => ['@type' => 'Organization', 'name' => 'Yellow Coop', 'url' => $site['url'] . '/'],
    ];
    if ($watch) $ld['url'] = $site['url'] . '/videos/' . $slug . '/';
    return $ld;
}

function yc_video_ld_tag($ld) {
    return '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
}

// The <video> element shared by the embedded figure and the watch page.
function yc_video_tag($n) {
    $base = '/assets/video/yc-v' . $n . '-r1';
    return '<video controls preload="none" playsinline width="1920" height="1080" poster="' . $base . '-poster.webp">'
        . '<source src="' . $base . '-web-16x9.mp4" type="video/mp4">'
        . '<track kind="captions" src="' . $base . '.vtt" srclang="en" label="English">'
        . 'Your browser cannot play this video. <a href="' . $base . '-web-16x9.mp4">Download it (MP4)</a>.'
        . '</video>';
}

// Embedded player for marketing and service pages: figure plus VideoObject JSON-LD,
// with a link to the watch page and full transcript in the caption bar.
function yc_video($n) {
    $v = yc_videos();
    if (!isset($v[$n])) return '';
    [$name, $desc, $iso, $len, $uploaded, $slug] = $v[$n];
    return '<figure class="yc-video">'
        . yc_video_tag($n)
        . '<figcaption>' . e($name) . ' <span>' . e($len) . ' &middot; captions available &middot; <a href="/videos/' . e($slug) . '/">Watch page &amp; full transcript</a></span></figcaption>'
        . '</figure>'
        . yc_video_ld_tag(yc_video_ld($n));
}

// Transcript cues read from the caption file: [[start seconds, text], ...]. Words are not changed.
function yc_video_cues($n) {
    $file = dirname(__DIR__) . '/assets/video/yc-v' . $n . '-r1.vtt';
    $cues = [];
    foreach (preg_split('/\R\s*\R/', trim((string) @file_get_contents($file))) as $block) {
        $lines = preg_split('/\R/', trim($block));
        foreach ($lines as $i => $line) {
            if (preg_match('/^(?:(\d+):)?(\d+):(\d+)\.\d+\s+-->/', $line, $m)) {
                $text = trim(implode(' ', array_map('trim', array_slice($lines, $i + 1))));
                if ($text !== '') $cues[] = [(int) $m[1] * 3600 + (int) $m[2] * 60 + (int) $m[3], $text];
                break;
            }
        }
    }
    return $cues;
}
