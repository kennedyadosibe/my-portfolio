<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/site-data.php';

startSecureSession();
header('Content-Type: text/html; charset=UTF-8');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$projects = [
    [
        'title' => 'Ken',
        'type' => 'Android',
        'category' => 'android',
        'summary' => 'Speaking to a phone should save time, not create mistakes. KEN lets users call contacts, open apps, set alarms, create reminders and control simple phone actions, while checking names before sensitive actions.',
        'role' => 'Android developer',
        'status' => 'Developed',
        'outcome' => 'Safer voice actions through contact-matching checks that prevent unintended calls.',
        'url' => '',
        'stack' => ['Java 17', 'Android SDK', 'Speech APIs'],
    ],
    [
        'title' => 'Daymark',
        'type' => 'Web + Android',
        'category' => 'web android',
        'summary' => 'Deadlines often feel like one large task. Daymark breaks assignments into smaller study sessions, places them before the due date and helps students see when their workload is becoming risky.',
        'role' => 'Full-stack and Android developer',
        'status' => 'Developed',
        'outcome' => 'Turns academic workload into prioritised schedules, reminders and early risk signals.',
        'url' => '',
        'stack' => ['PHP', 'MySQL', 'Java', 'SQLite'],
    ],
    [
        'title' => 'BOTECH Digital Campus',
        'type' => 'Web Platform',
        'category' => 'web',
        'summary' => 'School records become difficult when notices, marks and user accounts are scattered. BOTECH Digital Campus brings those workflows together so staff and students can find what they need more easily.',
        'role' => 'Full-stack developer',
        'status' => 'Developed',
        'outcome' => 'Centralises role-based academic, results and school-content workflows in one platform.',
        'url' => 'https://github.com/kennedyadosibe/bolgatanga-technical-institute-site',
        'stack' => ['PHP', 'MariaDB', 'Bootstrap'],
    ],
    [
        'title' => 'RichCare',
        'type' => 'Healthcare System',
        'category' => 'web',
        'summary' => 'Patient care slows when appointments, records, laboratory results, prescriptions and billing live separately. RichCare connects those steps so hospital staff can work from the same patient journey.',
        'role' => 'Full-stack developer',
        'status' => 'Developed',
        'outcome' => 'Connects clinical and administrative workflows across hospital departments.',
        'url' => 'https://github.com/kennedyadosibe/RichCare-Hospital-Management-System',
        'stack' => ['PHP', 'MySQL', 'JavaScript'],
    ],
    [
        'title' => 'Trenchkid Foundation',
        'type' => 'Nonprofit Platform',
        'category' => 'web',
        'summary' => 'TSF needed a digital home that could tell its story, receive verified donations and stay active without editing code. The platform brings outreach, giving and content management into one secure system.',
        'role' => 'Full-stack developer',
        'status' => 'Developed',
        'outcome' => 'Combines verified online donations with secure content and administrator controls.',
        'url' => 'https://github.com/kennedyadosibe/TSF-Trenchkid-Support-Foundation-App-',
        'stack' => ['PHP', 'MySQL', 'Paystack API'],
    ],
    [
        'title' => 'Handout Ordering',
        'type' => 'Payment Platform',
        'category' => 'web',
        'summary' => 'Buying printed handouts should not depend on paper lists and manual payment checks. This system gives students receipts and collection updates while helping administrators track orders and revenue.',
        'role' => 'Full-stack developer',
        'status' => 'Developed',
        'outcome' => 'Digitises ordering, payment receipts, collection tracking and administrative reporting.',
        'url' => 'https://github.com/kennedyadosibe/handout_payment_system',
        'stack' => ['PHP', 'MySQL', 'JavaScript'],
    ],
];

$projects = publishedProjects($projects);

$projectScreenshots = [
    'Ken' => [
        ['src' => 'assets/images/projects/ken/voice-assistant-home.jpeg', 'alt' => 'KEN personal voice assistant home screen with speech controls and contact aliases', 'caption' => 'Voice assistant home'],
    ],
    'Daymark' => [
        ['src' => 'assets/images/projects/daymark/daily-overview.jpeg', 'alt' => 'Daymark daily overview showing assignment planning and study progress', 'caption' => 'Daily overview'],
        ['src' => 'assets/images/projects/daymark/assignment-plan.jpeg', 'alt' => 'Daymark assignment form for turning a deadline into a study plan', 'caption' => 'Assignment planning'],
        ['src' => 'assets/images/projects/daymark/academic-plan.jpeg', 'alt' => 'Daymark academic plan with weekly and assignment views', 'caption' => 'Academic plan'],
        ['src' => 'assets/images/projects/daymark/reminder-settings.jpeg', 'alt' => 'Daymark reminder and study-hours settings', 'caption' => 'Reminder settings'],
    ],
];

$profilePhotos = [
    [
        'src' => 'assets/images/kentechx-profile.jpeg',
        'alt' => 'Kennedy Adosibe Awine working on a laptop beneath the KentechX name',
        'position' => '50% 42%',
    ],
    [
        'src' => 'assets/images/profile-gallery/professional-city.jpeg',
        'alt' => 'Kennedy Adosibe Awine in professional attire in Accra',
        'position' => '50% 34%',
    ],
    [
        'src' => 'assets/images/profile-gallery/professional-team.jpeg',
        'alt' => 'Kennedy Adosibe Awine with colleagues at a professional event',
        'position' => '50% 38%',
    ],
    [
        'src' => 'assets/images/profile-gallery/professional-working-phone.jpeg',
        'alt' => 'Kennedy Adosibe Awine working with a phone and laptop',
        'position' => '50% 35%',
    ],
    [
        'src' => 'assets/images/profile-gallery/campus-walk.jpeg',
        'alt' => 'Kennedy Adosibe Awine walking on campus in professional attire',
        'position' => '54% 38%',
    ],
    [
        'src' => 'assets/images/profile-gallery/casual-portrait.jpeg',
        'alt' => 'Casual portrait of Kennedy Adosibe Awine',
        'position' => '50% 34%',
    ],
    [
        'src' => 'assets/images/profile-gallery/technology-visit.jpeg',
        'alt' => 'Kennedy Adosibe Awine during a technology visit',
        'position' => '68% 35%',
    ],
    [
        'src' => 'assets/images/profile-gallery/working-laptop.jpeg',
        'alt' => 'Kennedy Adosibe Awine focused on work at his laptop',
        'position' => '50% 38%',
    ],
];

foreach ($projects as &$project) {
    $project['screenshots'] = $projectScreenshots[$project['title']] ?? [];
}
unset($project);

$content = siteSettings([
    'hero_badge' => 'Software built around real work',
    'hero_intro' => "I'm Kennedy Adosibe Awine, a Ghanaian software developer growing into cybersecurity analysis and cloud engineering.",
    'hero_headline_line1' => 'Useful software starts',
    'hero_headline_line2' => 'with a real problem.',
    'hero_copy' => 'Through KentechX, I build practical web and Android tools while developing Cisco cybersecurity analyst skills and exploring cloud engineering. AI engineering is a direction I hope to explore next.',
    'about_title' => 'Technology should fit the work, not complicate it.',
    'about_lead' => 'KentechX is where I turn everyday problems into software people can understand and use.',
    'about_body_1' => 'I start by learning how the work happens now: who is involved, what slows them down and what information needs to move. Then I shape the forms, dashboards, permissions and database around that real workflow.',
    'about_body_2' => 'My Cisco-focused cybersecurity and networking studies help me look beyond the screen. I am growing toward cloud engineering, with an interest in how secure infrastructure, reliable applications and responsible AI can work together.',
    'journey_title' => 'My path into technology.',
    'journey_intro' => 'It started with computer hardware in Bolgatanga and grew into software, networks and a desire to build technology that makes a useful difference.',
    'journey_body_1' => 'My journey in technology began at Bolgatanga Technical Institute, where I studied Computer Hardware and developed a strong interest in computers, networking and practical problem-solving. After completing BOTECH in 2024, I continued my education at Accra Technical University, where I am pursuing a BTech in Computer Science.',
    'journey_body_2' => 'At ATU, I have expanded my knowledge in programming, web development, databases, networking, cloud computing and software development. I have also built practical projects, including web applications, Android systems, student management platforms and technology-based solutions for real problems.',
    'journey_body_3' => 'I use modern tools, including artificial intelligence, to support research, development, debugging and productivity, while ensuring that I understand, test and improve the solutions I create.',
    'journey_body_4' => 'I am building a career across software development, cybersecurity and cloud engineering. I am also interested in exploring AI engineering in the future, while continuing to create useful technology for Ghana and beyond.',
    'contact_title' => 'What are you trying to improve?',
    'contact_copy' => 'Tell me about the work, the bottleneck or the idea. I can help you think through a practical system that fits the people who will use it.',
    'contact_email' => 'adosibeken@gmail.com',
    'github_url' => 'https://github.com/kennedyadosibe',
    'linkedin_url' => 'https://www.linkedin.com/in/kennedy-awine-adosibe-836164348',
    'cv_path' => 'assets/documents/Kennedy-Adosibe-Awine-CV-Updated.pdf',
]);
$reports = publishedReports();

$skills = [
    [
        'number' => '01',
        'title' => 'Full-stack Web Development',
        'text' => 'I build the parts people use and the systems behind them, from forms and dashboards to permissions, reporting and database workflows.',
        'items' => ['PHP', 'JavaScript', 'HTML5 & CSS3', 'Bootstrap', 'REST APIs', 'Secure sessions'],
    ],
    [
        'number' => '02',
        'title' => 'Android & Java',
        'text' => 'I create Android tools that turn everyday tasks into clear actions, reminders and safer mobile workflows.',
        'items' => ['Java 17', 'Android SDK', 'Gradle', 'SQLite', 'Speech APIs', 'Permissions'],
    ],
    [
        'number' => '03',
        'title' => 'Databases & System Design',
        'text' => 'I structure data so records stay organised, roles stay clear and systems remain easier to maintain.',
        'items' => ['MySQL', 'MariaDB', 'SQLite', 'SQL', 'Data modelling', 'Normalisation'],
    ],
    [
        'number' => '04',
        'title' => 'Network & Security Foundations',
        'text' => 'I study how traffic moves, how access is controlled and how systems can fail, so the software I build is safer and easier to troubleshoot.',
        'items' => ['CCNA path', 'IPv4 & VLANs', 'DHCP & DNS', 'Routing', 'MFA', 'Audit logs'],
    ],
];
$canonicalUrl = siteUrl();
$profileImageUrl = siteUrl('assets/images/kentechx-profile.jpeg');
$socialCardUrl = siteUrl('assets/images/kentechx-social-card-1200x630.png');
$structuredData = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Person',
            '@id' => $canonicalUrl . '#kennedy-adosibe-awine',
            'name' => 'Kennedy Adosibe Awine',
            'alternateName' => ['Kennedy Awine', 'Adosibe Ken', 'KentechX'],
            'url' => $canonicalUrl,
            'image' => $profileImageUrl,
            'jobTitle' => 'Software Developer',
            'description' => 'Ghanaian software developer behind KentechX, developing Cisco cybersecurity analyst skills and pursuing cloud engineering, with an interest in future AI engineering.',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Accra',
                'addressCountry' => 'GH',
            ],
            'sameAs' => [$content['github_url'], $content['linkedin_url']],
            'knowsAbout' => [
                'Full-stack web development',
                'Android development',
                'PHP',
                'Java',
                'JavaScript',
                'MySQL',
                'Network engineering',
                'Cybersecurity',
            ],
            'alumniOf' => [
                ['@type' => 'CollegeOrUniversity', 'name' => 'Accra Technical University'],
                ['@type' => 'EducationalOrganization', 'name' => 'Bolgatanga Technical Institute'],
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $canonicalUrl . '#website',
            'url' => $canonicalUrl,
            'name' => 'KentechX',
            'alternateName' => 'Kennedy Adosibe Awine Portfolio',
            'description' => 'The portfolio of Kennedy Adosibe Awine, a Ghanaian software developer exploring cybersecurity, cloud engineering and future AI engineering.',
            'publisher' => ['@id' => $canonicalUrl . '#kennedy-adosibe-awine'],
        ],
    ],
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Meet Kennedy Adosibe Awine, Ghanaian software developer behind KentechX, building web and Android tools while developing Cisco cybersecurity analyst skills and cloud engineering expertise.">
    <meta name="robots" content="index, follow, max-image-preview:large">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <title>Kennedy Adosibe Awine | KentechX Software Developer</title>
    <link rel="canonical" href="<?= siteEscape($canonicalUrl) ?>">
    <meta property="og:type" content="profile">
    <meta property="og:site_name" content="KentechX">
    <meta property="og:title" content="Kennedy Adosibe Awine | KentechX">
    <meta property="og:description" content="Kennedy Adosibe Awine builds web and Android tools through KentechX while developing Cisco cybersecurity analyst skills and exploring cloud engineering. AI is a future direction.">
    <meta property="og:url" content="<?= siteEscape($canonicalUrl) ?>">
    <meta property="og:image" content="<?= siteEscape($socialCardUrl) ?>">
    <meta property="og:image:secure_url" content="<?= siteEscape($socialCardUrl) ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="KentechX by Kennedy Adosibe Awine—software development, network engineering and cybersecurity">
    <meta property="profile:first_name" content="Kennedy">
    <meta property="profile:last_name" content="Adosibe Awine">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Kennedy Adosibe Awine | KentechX">
    <meta name="twitter:description" content="Meet Kennedy Adosibe Awine: Ghanaian software developer, KentechX founder, and aspiring Cisco cybersecurity analyst and cloud engineer.">
    <meta name="twitter:image" content="<?= siteEscape($socialCardUrl) ?>">
    <meta name="twitter:image:alt" content="KentechX by Kennedy Adosibe Awine">
    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <link rel="icon" type="image/jpeg" href="assets/images/kentechx-profile.jpeg">
    <link rel="apple-touch-icon" href="assets/images/kentechx-profile.jpeg">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>" rel="stylesheet">
</head>
<body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="90" tabindex="0">
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="#home" aria-label="KentechX by Kennedy Awine, home">
                <img
                    class="brand-avatar"
                    src="assets/images/kentechx-profile.jpeg"
                    alt=""
                    width="42"
                    height="42"
                >
                <span class="brand-word">Ken<span>tech</span>X<small>Built by Kennedy Awine</small></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                    <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                    <?php if ($reports): ?><li class="nav-item"><a class="nav-link" href="#reports">Reports</a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link" href="#journey">Journey</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= siteEscape($content['cv_path']) ?>" download>CV</a></li>
                    <li class="nav-item ms-lg-2"><a class="btn btn-primary nav-cta" href="#contact">Contact me</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section" id="home">
            <div class="hero-shape hero-shape-one"></div>
            <div class="hero-shape hero-shape-two"></div>
            <div class="container position-relative">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-7">
                        <div class="availability-badge mb-4">
                            <span></span> <?= siteEscape($content['hero_badge']) ?>
                        </div>
                        <p class="hero-intro mb-3"><?= siteEscape($content['hero_intro']) ?></p>
                        <div class="headline-card mb-4">
                            <div class="headline-card-top">
                                <span>Why KentechX exists</span>
                                <span class="headline-signal"><i></i> KentechX / 01</span>
                            </div>
                            <h1 class="display-2 fw-bold">
                                <?= siteEscape($content['hero_headline_line1']) ?><br>
                                <span><?= siteEscape($content['hero_headline_line2']) ?></span>
                            </h1>
                        </div>
                        <p class="hero-copy mb-4"><?= siteEscape($content['hero_copy']) ?></p>
                        <div class="d-flex flex-wrap gap-3">
                            <a class="btn btn-primary btn-lg" href="#projects">
                                See what I have built <i class="bi bi-arrow-down-right ms-2"></i>
                            </a>
                            <a class="btn btn-dark btn-lg" href="<?= siteEscape($content['cv_path']) ?>" download>
                                Download CV <i class="bi bi-download ms-2"></i>
                            </a>
                            <a class="btn btn-outline-dark btn-lg" href="#about">Meet the developer</a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="profile-panel">
                            <div
                                class="carousel slide carousel-fade profile-carousel"
                                id="profileCarousel"
                                data-bs-ride="carousel"
                                data-bs-interval="5000"
                                data-bs-pause="hover"
                                data-bs-touch="true"
                                aria-label="Kennedy Adosibe Awine photo gallery"
                            >
                                <div class="carousel-inner">
                                    <?php foreach ($profilePhotos as $index => $photo): ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                            <img
                                                class="profile-image"
                                                src="<?= siteEscape($photo['src']) ?>"
                                                alt="<?= siteEscape($photo['alt']) ?>"
                                                width="960"
                                                height="1280"
                                                style="--profile-position: <?= siteEscape($photo['position']) ?>"
                                                <?= $index === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
                                            >
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button class="profile-carousel-control profile-carousel-prev" type="button" data-bs-target="#profileCarousel" data-bs-slide="prev">
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                    <span class="visually-hidden">Previous photo</span>
                                </button>
                                <button class="profile-carousel-control profile-carousel-next" type="button" data-bs-target="#profileCarousel" data-bs-slide="next">
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                    <span class="visually-hidden">Next photo</span>
                                </button>
                            </div>
                            <div class="profile-brand-chip">
                                <i class="bi bi-code-slash"></i> KentechX
                            </div>
                            <div class="profile-card-content">
                                <p class="small-label">Software developer / KentechX</p>
                                <h2>I build software that helps real work move better.</h2>
                                <div class="profile-meta">
                                    <span><i class="bi bi-geo-alt"></i> Accra, Ghana</span>
                                    <span><i class="bi bi-laptop"></i> Web / Android / Databases</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hero-stats row g-0">
                    <div class="col-6 col-md-3 stat"><strong><?= count($projects) ?></strong><span>Software systems</span></div>
                    <div class="col-6 col-md-3 stat"><strong>Web</strong><span>PHP + MySQL</span></div>
                    <div class="col-6 col-md-3 stat"><strong>Android</strong><span>Java development</span></div>
                    <div class="col-6 col-md-3 stat"><strong>CCNA</strong><span>Supporting foundation</span></div>
                </div>
            </div>
        </section>

        <section class="section-padding bg-white" id="about">
            <div class="container">
                <div class="row gy-5 align-items-start">
                    <div class="col-lg-5">
                        <p class="section-tag">How I approach the work</p>
                        <h2 class="section-title"><?= siteEscape($content['about_title']) ?></h2>
                    </div>
                    <div class="col-lg-6 offset-lg-1">
                        <p class="lead about-lead"><?= siteEscape($content['about_lead']) ?></p>
                        <p class="text-secondary"><?= siteEscape($content['about_body_1']) ?></p>
                        <p class="text-secondary mb-0"><?= siteEscape($content['about_body_2']) ?></p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding skills-section" id="skills">
            <div class="container">
                <div class="section-heading-row">
                    <div>
                        <p class="section-tag">What I bring</p>
                        <h2 class="section-title mb-0">The tools behind dependable systems.</h2>
                    </div>
                    <p class="section-summary">A focused development stack for building useful web and Android systems, strengthened by database, networking and security fundamentals.</p>
                </div>
                <div class="row g-4 mt-4">
                    <?php foreach ($skills as $skill): ?>
                        <div class="col-md-6">
                            <article class="skill-card h-100">
                                <div class="skill-card-head">
                                    <span><?= htmlspecialchars($skill['number']) ?></span>
                                    <i class="bi bi-arrow-up-right"></i>
                                </div>
                                <h3><?= htmlspecialchars($skill['title']) ?></h3>
                                <p><?= htmlspecialchars($skill['text']) ?></p>
                                <div class="skill-tags">
                                    <?php foreach ($skill['items'] as $item): ?>
                                        <span><?= htmlspecialchars($item) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section-padding bg-white" id="projects">
            <div class="container">
                <div class="section-heading-row">
                    <div>
                        <p class="section-tag">Selected work</p>
                        <h2 class="section-title mb-0">Systems built for needs I could see.</h2>
                    </div>
                    <div class="project-filters" role="group" aria-label="Filter projects">
                        <button class="filter-btn active" type="button" data-filter="all">All</button>
                        <button class="filter-btn" type="button" data-filter="web">Web</button>
                        <button class="filter-btn" type="button" data-filter="android">Android</button>
                    </div>
                </div>
                <div class="row g-4 mt-4" id="projectGrid">
                    <?php foreach ($projects as $index => $project): ?>
                        <div class="col-md-6 col-xl-4 project-item" data-category="<?= htmlspecialchars($project['category']) ?>">
                            <article class="project-card h-100">
                                <div class="project-number"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></div>
                                <div class="project-body">
                                    <span class="project-type"><?= htmlspecialchars($project['type']) ?></span>
                                    <h3><?= htmlspecialchars($project['title']) ?></h3>
                                    <span class="project-summary-label">What it solves</span>
                                    <p><?= htmlspecialchars($project['summary']) ?></p>
                                </div>
                                <?php if (!empty($project['screenshots'])): ?>
                                    <div class="project-gallery">
                                        <div class="project-gallery-heading">
                                            <span>Inside <?= siteEscape($project['title']) ?></span>
                                            <small>Tap to expand</small>
                                        </div>
                                        <div class="project-screenshots count-<?= min(4, count($project['screenshots'])) ?>" aria-label="<?= siteEscape($project['title']) ?> application screenshots">
                                            <?php foreach ($project['screenshots'] as $screenshot): ?>
                                                <button
                                                    class="project-screenshot"
                                                    type="button"
                                                    data-project-image="<?= siteEscape($screenshot['src']) ?>"
                                                    data-project-image-alt="<?= siteEscape($screenshot['alt']) ?>"
                                                    data-project-image-caption="<?= siteEscape($screenshot['caption']) ?>"
                                                    aria-label="Open <?= siteEscape($screenshot['caption']) ?> screenshot"
                                                >
                                                    <img src="<?= siteEscape($screenshot['src']) ?>" alt="<?= siteEscape($screenshot['alt']) ?>" loading="lazy" width="576" height="1280">
                                                </button>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($project['role']) || !empty($project['status'])): ?>
                                    <div class="project-proof">
                                        <?php if (!empty($project['role'])): ?><div><span>My role</span><strong><?= siteEscape($project['role']) ?></strong></div><?php endif; ?>
                                        <?php if (!empty($project['status'])): ?><div><span>Status</span><strong><?= siteEscape($project['status']) ?></strong></div><?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($project['outcome'])): ?>
                                    <div class="project-outcome"><i class="bi bi-check2-circle"></i><span><?= siteEscape($project['outcome']) ?></span></div>
                                <?php endif; ?>
                                <div class="project-stack">
                                    <?php foreach ($project['stack'] as $technology): ?>
                                        <span><?= htmlspecialchars($technology) ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (!empty($project['url'])): ?>
                                    <a class="project-link" href="<?= siteEscape($project['url']) ?>" target="_blank" rel="noopener noreferrer">View project <i class="bi bi-arrow-up-right"></i></a>
                                <?php endif; ?>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php if ($reports): ?>
            <section class="section-padding reports-section" id="reports">
                <div class="container">
                    <div class="reports-header">
                        <div>
                            <p class="section-tag">Lessons from the work</p>
                            <h2>What building has <span>taught me.</span></h2>
                        </div>
                        <div class="reports-header-note">
                            <span><?= str_pad((string)count($reports), 2, '0', STR_PAD_LEFT) ?> / Published</span>
                                <p>Notes on the problems, decisions and lessons behind the systems I build and study.</p>
                        </div>
                    </div>
                    <div class="row g-4 reports-grid <?= count($reports) === 1 ? 'single-report' : '' ?>">
                        <?php foreach ($reports as $index => $report): ?>
                            <div class="<?= count($reports) === 1 ? 'col-12' : 'col-md-6 col-xl-4' ?>">
                                <article class="report-card h-100 <?= !empty($report['image_path']) ? 'has-image' : '' ?>">
                                    <?php if (!empty($report['image_path'])): ?>
                                        <a class="report-card-image" href="report.php?slug=<?= rawurlencode((string)$report['slug']) ?>" aria-label="Read <?= siteEscape($report['title']) ?>">
                                            <img src="<?= siteEscape($report['image_path']) ?>" alt="<?= siteEscape($report['image_alt'] ?: $report['title']) ?>" loading="lazy">
                                        </a>
                                    <?php endif; ?>
                                    <div class="report-card-content">
                                        <div class="report-card-meta">
                                            <span><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                            <time datetime="<?= siteEscape((string)$report['published_at']) ?>">
                                                <?= siteEscape(date('M j, Y', strtotime((string)$report['published_at']))) ?>
                                            </time>
                                        </div>
                                        <h3><?= siteEscape($report['title']) ?></h3>
                                        <p><?= siteEscape($report['excerpt']) ?></p>
                                        <a class="report-card-read" href="report.php?slug=<?= rawurlencode((string)$report['slug']) ?>">
                                            Read the full report <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <section class="section-padding journey-section" id="journey">
            <div class="container">
                <div class="row gy-5">
                    <div class="col-lg-5">
                        <div class="journey-feature-card">
                            <div class="journey-card-meta">
                                <span>Growth track</span>
                                <i class="bi bi-diagram-3"></i>
                            </div>
                            <p class="section-tag light">My journey</p>
                            <h2 class="section-title text-white"><?= siteEscape($content['journey_title']) ?></h2>
                            <p class="journey-intro"><?= siteEscape($content['journey_intro']) ?></p>
                            <div class="journey-pulse">
                                <span></span> BTech Computer Science / CCNA path
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 offset-lg-1">
                        <div class="journey-stack">
                            <div class="journey-item">
                                <span>01</span>
                                <div>
                                    <small>BOTECH / 2024</small>
                                    <h3>Hardware foundations</h3>
                                    <p><?= siteEscape($content['journey_body_1']) ?></p>
                                </div>
                            </div>
                            <div class="journey-item">
                                <span>02</span>
                                <div>
                                    <small>ATU / CURRENT</small>
                                    <h3>Computer science growth</h3>
                                    <p><?= siteEscape($content['journey_body_2']) ?></p>
                                </div>
                            </div>
                            <div class="journey-item">
                                <span>03</span>
                                <div>
                                    <small>PRACTICE / PROJECTS</small>
                                    <h3>Building with modern tools</h3>
                                    <p><?= siteEscape($content['journey_body_3']) ?></p>
                                </div>
                            </div>
                            <div class="journey-item">
                                <span>04</span>
                                <div>
                                    <small>VISION / GHANA &amp; BEYOND</small>
                                    <h3>Engineering for impact</h3>
                                    <p><?= siteEscape($content['journey_body_4']) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding bg-white" id="education">
            <div class="container">
                <div class="row gy-5 align-items-start">
                    <div class="col-lg-4">
                        <p class="section-tag">Education</p>
                        <h2 class="section-title">The training behind the work.</h2>
                    </div>
                    <div class="col-lg-7 offset-lg-1">
                        <article class="education-item">
                            <div class="education-marker"></div>
                            <div>
                                <span>Current</span>
                                <h3>Bachelor of Technology in Computer Science</h3>
                                <p>Accra Technical University</p>
                            </div>
                        </article>
                        <article class="education-item">
                            <div class="education-marker"></div>
                            <div>
                                <span>Technical training</span>
                                <h3>Computer Hardware</h3>
                                <p>Bolgatanga Technical Institute</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section" id="contact">
            <div class="container">
                <div class="row gy-5">
                    <div class="col-lg-5">
                        <p class="section-tag light">Let us talk about the problem</p>
                        <h2 class="section-title text-white"><?= siteEscape($content['contact_title']) ?></h2>
                        <p class="contact-copy"><?= siteEscape($content['contact_copy']) ?></p>
                        <div class="contact-location"><i class="bi bi-geo-alt"></i> Accra, Ghana</div>
                        <div class="social-links" aria-label="Professional profiles">
                            <a href="mailto:<?= siteEscape($content['contact_email']) ?>">
                                <i class="bi bi-envelope"></i>
                                <span>Email<small><?= siteEscape($content['contact_email']) ?></small></span>
                            </a>
                            <a href="<?= siteEscape($content['github_url']) ?>" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-github"></i>
                                <span>GitHub<small>@kennedyadosibe</small></span>
                            </a>
                            <a href="<?= siteEscape($content['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-linkedin"></i>
                                <span>LinkedIn<small>Kennedy Awine Adosibe</small></span>
                            </a>
                            <a href="<?= siteEscape($content['cv_path']) ?>" download>
                                <i class="bi bi-file-earmark-person"></i>
                                <span>Download CV<small>Professional PDF · One page</small></span>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 offset-lg-1">
                        <div id="formAlert" class="alert d-none" role="alert"></div>
                        <form id="contactForm" action="contact.php" method="post" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Name</label>
                                    <input class="form-control" id="name" name="name" type="text" maxlength="100" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email</label>
                                    <input class="form-control" id="email" name="email" type="email" maxlength="190" required>
                                    <div class="invalid-feedback">Please enter a valid email.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="subject">Subject</label>
                                    <input class="form-control" id="subject" name="subject" type="text" maxlength="150" required>
                                    <div class="invalid-feedback">Please enter a subject.</div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="message">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" maxlength="3000" required></textarea>
                                    <div class="invalid-feedback">Please enter your message.</div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-light btn-lg w-100" type="submit">
                                        <span class="button-text">Send message</span>
                                        <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> KentechX &middot; Kennedy Adosibe Awine</span>
            <span>
                <a href="<?= siteEscape($content['github_url']) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
                &middot;
                <a href="<?= siteEscape($content['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                &middot;
                <a href="<?= siteEscape($content['cv_path']) ?>" download>CV</a>
                &middot;
                <a href="admin/">Admin</a>
            </span>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" type="button" aria-label="Back to top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <div class="modal fade project-image-modal" id="projectImageModal" tabindex="-1" aria-labelledby="projectImageCaption" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="projectImageCaption">Project screenshot</h2>
                    <div class="project-modal-actions">
                        <a class="btn btn-sm btn-outline-light" id="projectImageDownload" href="#" download>Download <i class="bi bi-download"></i></a>
                        <button class="btn-close btn-close-white" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body">
                    <img id="projectImageFull" src="" alt="">
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
</body>
</html>
