<?php
// Force Canonical Domain (non-www and HTTPS) to resolve GSC duplicate canonical issues
$requestHost = $_SERVER['HTTP_HOST'] ?? '';
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
if (stripos($requestHost, 'www.') === 0 || (!$isHttps && $requestHost !== 'localhost' && $requestHost !== '127.0.0.1')) {
    $canonicalHost = preg_replace('/^www\./i', '', $requestHost);
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    if (!empty($canonicalHost) && $canonicalHost !== 'localhost' && $canonicalHost !== '127.0.0.1') {
        header("HTTP/1.1 301 Moved Permanently");
        header("Location: https://{$canonicalHost}{$uri}");
        exit;
    }
}

// Always ensure fresh content & purge old server RAM cache
header('X-LiteSpeed-Purge: *');
header('Cache-Control: no-cache, no-store, must-revalidate');
$dataFile = __DIR__ . '/data/portfolio.json';
$portfolio = [
    'hero' => [],
    'skills' => [],
    'projects' => [],
    'experience' => [],
    'messages' => []
];

if (file_exists($dataFile)) {
    $json = file_get_contents($dataFile);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $portfolio = array_merge($portfolio, $decoded);
    }
}

$hero = $portfolio['hero'];
$skills = $portfolio['skills'];
$projects = $portfolio['projects'];
$experience = $portfolio['experience'] ?? [];

// Compute live project category counts
$catCounts = [
    'all' => count($projects),
    'enterprise' => 0,
    'fullstack' => 0,
    'ecom' => 0,
    'mobile' => 0,
    'frontend' => 0
];
foreach ($projects as $proj) {
    $c = $proj['category'] ?? 'fullstack';
    if (!isset($catCounts[$c])) {
        $catCounts[$c] = 0;
    }
    $catCounts[$c]++;
}

// Public-safe subset for client-side JS (never expose private messages or admin hashes)
$publicPortfolio = [
    'hero' => $hero,
    'skills' => $skills,
    'projects' => $projects,
    'experience' => $experience
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sahashra Janith Damsara | Full-Stack Software Engineer &amp; Web Developer</title>
  <meta name="description" content="Official portfolio of Sahashra Janith Damsara (Janith Damsara) — Full-Stack Software Engineer &amp; Web Developer based in Galle, Sri Lanka. Specializing in PHP, MySQL, Java, Flutter, Android Apps, WMS/POS, and LMS Systems." />

  <!-- Open Graph Meta Tags -->
  <meta property="og:site_name" content="Sahashra Janith Damsara Portfolio" />
  <meta property="og:title" content="Sahashra Janith Damsara | Full-Stack Software Engineer &amp; Web Developer" />
  <meta property="og:description" content="Official portfolio of Sahashra Janith Damsara (Janith Damsara) — Full-Stack Software Engineer &amp; Web Developer in Sri Lanka. Explore live enterprise WMS/POS systems, LMS portals, and mobile apps." />
  <meta property="og:image" content="https://sahashrajanith.site/assets/images/sahashra_portrait.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="Sahashra Janith Damsara - Software Engineer" />
  <meta property="og:url" content="https://sahashrajanith.site/" />
  <meta property="og:type" content="profile" />
  <meta property="profile:first_name" content="Sahashra Janith" />
  <meta property="profile:last_name" content="Damsara" />
  <meta property="profile:username" content="sahashrajanith" />

  <!-- Twitter Card Meta Tags -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Sahashra Janith Damsara | Full-Stack Software Engineer" />
  <meta name="twitter:description" content="Discover full-stack web platforms, WMS/POS systems, LMS portals, and Flutter/Android mobile apps built by Sahashra Janith Damsara." />
  <meta name="twitter:image" content="https://sahashrajanith.site/assets/images/sahashra_portrait.jpg" />

  <!-- Search Engine Optimization (SEO) & Verification -->
  <meta name="google-site-verification" content="foj3BRnJ9HxGMsXSbAKuZ3CNFHmKP5Di-CvJr-Ioxb4" />
  <link rel="canonical" href="https://sahashrajanith.site/" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  <meta name="author" content="Sahashra Janith Damsara (Janith)" />
  <meta name="keywords" content="Janith, Sahashra, Sahashra Janith, Janith Damsara, Sahashra Janith Damsara, J.A. Sahashra Janith, Janith Galle, Janith Developer Sri Lanka, Sahashra Software Engineer, Full-Stack Developer Sri Lanka, Janith Portfolio, Web Developer Sri Lanka, Software Engineer Galle, Flutter Developer Sri Lanka, POS System Sri Lanka, WMS Developer Sri Lanka" />

  <!-- Google Knowledge Graph Schema (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Person",
        "@id": "https://sahashrajanith.site/#person",
        "name": "Sahashra Janith Damsara",
        "givenName": "Sahashra Janith",
        "familyName": "Damsara",
        "additionalName": "Janith",
        "alternateName": [
          "Janith",
          "Sahashra",
          "Sahashra Janith",
          "Janith Damsara",
          "J.A. Sahashra Janith Damsara",
          "Janith Developer",
          "Sahashra Janith Developer Sri Lanka"
        ],
        "jobTitle": "Full-Stack Software Engineer & Web Developer",
        "url": "https://sahashrajanith.site/",
        "image": {
          "@type": "ImageObject",
          "url": "https://sahashrajanith.site/assets/images/sahashra_portrait.jpg",
          "caption": "Sahashra Janith Damsara"
        },
        "sameAs": [
          "https://github.com/sahashrajanith",
          "https://github.com/janithjanithdamsara-coder",
          "https://www.linkedin.com/in/sahashra-janith-6422353a1"
        ],
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Galle",
          "addressRegion": "Southern Province",
          "addressCountry": "Sri Lanka"
        },
        "alumniOf": [
          {
            "@type": "EducationalOrganization",
            "name": "National Vocational Training Institute (NVTI)"
          }
        ],
        "hasCredential": [
          {
            "@type": "EducationalOccupationalCredential",
            "name": "NVQ Level 4 in Software Development",
            "credentialCategory": "degree"
          },
          {
            "@type": "EducationalOccupationalCredential",
            "name": "Diploma in Information & Communication Technology",
            "recognizedBy": {
              "@type": "EducationalOrganization",
              "name": "NVTI"
            }
          }
        ],
        "knowsAbout": [
          "Full-Stack Web Development",
          "Software Engineering",
          "PHP",
          "MySQL",
          "Java",
          "Flutter & Dart",
          "Android App Development",
          "JavaScript (ES6+)",
          "Three.js & WebGL",
          "Warehouse Management Systems (WMS)",
          "Point of Sale (POS) Systems",
          "Learning Management Systems (LMS)",
          "E-Commerce Architecture",
          "REST APIs & PayHere Integration"
        ],
        "description": "Sahashra Janith Damsara (Janith Damsara) is a Full-Stack Software Engineer & Web Developer based in Galle, Sri Lanka. Expert in PHP, MySQL, Java, Flutter, Android Apps, WMS/POS, and production web systems."
      },
      {
        "@type": "WebSite",
        "@id": "https://sahashrajanith.site/#website",
        "url": "https://sahashrajanith.site/",
        "name": "Sahashra Janith Damsara Portfolio",
        "publisher": {
          "@id": "https://sahashrajanith.site/#person"
        },
        "inLanguage": "en-US"
      }
    ]
  }
  </script>

  <!-- Official Favicons for Google Search Results & Web Browsers -->
  <link rel="icon" type="image/x-icon" href="favicon.ico" />
  <link rel="shortcut icon" href="favicon.ico" />
  <link rel="icon" type="image/png" sizes="48x48" href="favicon-48x48.png" />
  <link rel="icon" type="image/png" sizes="96x96" href="favicon-96x96.png" />
  <link rel="icon" type="image/png" sizes="192x192" href="favicon-192x192.png" />
  <link rel="apple-touch-icon" sizes="180x180" href="apple-touch-icon.png" />

  <!-- Preconnect to Font & CDN Servers -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />

  <!-- Preload Hero LCP Image -->
  <link rel="preload" as="image" href="assets/images/sahashra_portrait_color_mobile.webp" media="(max-width: 768px)" fetchpriority="high" type="image/webp" />
  <link rel="preload" as="image" href="assets/images/sahashra_portrait_color.webp" media="(min-width: 769px)" fetchpriority="high" type="image/webp" />

  <!-- Premium Modern Google Fonts with display=swap -->
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" media="print" onload="this.media='all'" />
  <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" /></noscript>

  <!-- Asynchronous FontAwesome 6 Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'" />
  <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" /></noscript>

  <!-- Main Stylesheet -->
  <link rel="preload" as="style" href="styles.min.css?v=4.1" />
  <link rel="stylesheet" href="styles.min.css?v=4.1" />
  <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-solid-900.woff2" as="font" type="font/woff2" crossorigin />
  <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/webfonts/fa-brands-400.woff2" as="font" type="font/woff2" crossorigin />
</head>
<body class="theme-cyber">

  <!-- Custom Mouse Cursor -->
  <div id="custom-cursor" class="custom-cursor"></div>
  <div id="custom-cursor-follower" class="custom-cursor-follower"></div>

  <!-- Three.js Ambient Particles Background Canvas -->
  <div id="canvas-container"></div>

  <!-- Toast Notification Container -->
  <div id="toast-container" class="toast-container"></div>

  <!-- Compact Floating Scroll To Top Button -->
  <button id="scroll-top-btn" class="scroll-top-widget" title="Back to Top" aria-label="Back to Top">
    <span class="scroll-top-icon">
      <i class="fa-solid fa-arrow-up"></i>
    </span>
  </button>

  <!-- Site Navigation Header -->
  <header class="site-header">
    <div class="container header-content">
      <a href="#hero" class="brand-logo">
        <span class="logo-text-full">SAHASHRA<span style="color:var(--accent-cyan)">.JANITH</span></span>
      </a>

      <!-- Desktop Navigation Menu -->
      <nav aria-label="Primary Navigation">
        <ul class="nav-menu">
          <li><a href="#hero" class="nav-link active">Home</a></li>
          <li><a href="#about" class="nav-link">About</a></li>
          <li><a href="#services" class="nav-link">Services</a></li>
          <li><a href="#experience" class="nav-link">Experience</a></li>
          <li><a href="#skills" class="nav-link">Skills</a></li>
          <li><a href="#projects" class="nav-link">Projects</a></li>
          <li><a href="#terminal" class="nav-link">Terminal</a></li>
          <li><a href="#contact" class="nav-link">Contact</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <div class="status-badge" title="Status: <?php echo htmlspecialchars($hero['availability'] ?? 'Available for Hire'); ?>">
          <div class="status-dot"></div>
          <span><?php echo htmlspecialchars($hero['availability'] ?? 'Available for Hire'); ?></span>
        </div>

        <button id="mobile-menu-toggle" class="icon-btn mobile-toggle-btn" title="Toggle Mobile Navigation" aria-label="Toggle Mobile Navigation">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Overlay & Drawer -->
  <div id="mobile-drawer-overlay" class="mobile-drawer-overlay"></div>
  <aside id="mobile-nav-drawer" class="mobile-nav-drawer" aria-label="Mobile Navigation">
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
      <div class="brand-logo">
        <span class="logo-text-full">SAHASHRA<span style="color:var(--accent-cyan)">.JANITH</span></span>
      </div>
      <button id="mobile-menu-close" class="icon-btn" aria-label="Close Menu">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>

    <ul class="mobile-nav-links">
      <li><a href="#hero" class="mobile-nav-link active"><i class="fa-solid fa-house" style="width:20px;"></i> Home</a></li>
      <li><a href="#about" class="mobile-nav-link"><i class="fa-solid fa-user" style="width:20px;"></i> About</a></li>
      <li><a href="#services" class="mobile-nav-link"><i class="fa-solid fa-layer-group" style="width:20px;"></i> Services</a></li>
      <li><a href="#experience" class="mobile-nav-link"><i class="fa-solid fa-briefcase" style="width:20px;"></i> Experience</a></li>
      <li><a href="#skills" class="mobile-nav-link"><i class="fa-solid fa-code" style="width:20px;"></i> Skills</a></li>
      <li><a href="#projects" class="mobile-nav-link"><i class="fa-solid fa-laptop-code" style="width:20px;"></i> Projects</a></li>
      <li><a href="#terminal" class="mobile-nav-link"><i class="fa-solid fa-terminal" style="width:20px;"></i> Terminal</a></li>
      <li><a href="#contact" class="mobile-nav-link"><i class="fa-solid fa-envelope" style="width:20px;"></i> Contact</a></li>
    </ul>

    <div style="margin-top:auto; padding-top:20px; border-top:1px solid var(--border-glass);">
      <div style="display:flex; gap:12px; justify-content:center;">
        <a href="<?php echo htmlspecialchars($hero['github'] ?? 'https://github.com/sahashrajanith'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="GitHub"><i class="fa-brands fa-github"></i></a>
        <a href="<?php echo htmlspecialchars($hero['linkedin'] ?? 'https://www.linkedin.com/in/sahashra-janith-6422353a1'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
        <a href="<?php echo htmlspecialchars($hero['whatsapp'] ?? 'https://wa.me/94773093941'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>
  </aside>

  <!-- Main Content Wrapper -->
  <main>

    <!-- Hero Section -->
    <section id="hero" class="hero-section">
      <div class="container hero-container-clean">
        <div class="hero-grid">

          <!-- Left Column: Hero Text Content -->
          <div class="hero-text-content reveal-on-scroll is-visible">
            <h1 class="hero-title">
              Hello, I'm <span class="hero-name"><?php echo htmlspecialchars($hero['name'] ?? 'Sahashra Janith'); ?></span>
            </h1>

            <p class="hero-subtitle">
              <?php echo htmlspecialchars($hero['subtitle'] ?? 'Full-Stack Software Engineer building high-performance enterprise WMS & POS systems, LMS & exam portals, e-commerce platforms, and Android/Flutter mobile apps.'); ?>
            </p>

            <div class="hero-cta-group">
              <a href="#projects" class="btn-primary">
                <span>View Live Projects</span>
                <i class="fa-solid fa-arrow-down" style="font-size:0.85rem;"></i>
              </a>

              <a href="#contact" class="btn-secondary">
                <i class="fa-solid fa-envelope" style="font-size:0.9rem;"></i>
                <span>Hire Me</span>
              </a>
            </div>

            <div class="hero-social-row">
              <a href="<?php echo htmlspecialchars($hero['github'] ?? 'https://github.com/sahashrajanith'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="GitHub Profile">
                <i class="fa-brands fa-github"></i>
              </a>
              <a href="<?php echo htmlspecialchars($hero['linkedin'] ?? 'https://www.linkedin.com/in/sahashra-janith-6422353a1'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="LinkedIn Profile">
                <i class="fa-brands fa-linkedin"></i>
              </a>
              <a href="mailto:<?php echo htmlspecialchars($hero['email'] ?? 'sahashrajanith@gmail.com'); ?>" class="icon-btn" title="Send Direct Email">
                <i class="fa-solid fa-envelope"></i>
              </a>
              <a href="<?php echo htmlspecialchars($hero['whatsapp'] ?? 'https://wa.me/94773093941'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="WhatsApp Chat">
                <i class="fa-brands fa-whatsapp"></i>
              </a>
            </div>
          </div>

          <!-- Right Column: Seamless Cutout Portrait with Smooth Bottom Fade -->
          <div class="hero-photo-column reveal-on-scroll is-visible">
            <div class="direct-portrait-wrapper">
              <div class="hero-portrait-glow" aria-hidden="true"></div>
              <picture>
                <source media="(max-width: 768px)" srcset="assets/images/sahashra_portrait_color_mobile.webp" width="340" height="435" type="image/webp">
                <source srcset="assets/images/sahashra_portrait_color.webp" type="image/webp">
                <img src="assets/images/sahashra_portrait_color.png" alt="Sahashra Janith Damsara - Full-Stack Software Engineer" class="direct-portrait-img" width="644" height="824" fetchpriority="high" decoding="async" />
              </picture>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- Trusted Systems & Deployed Clients Strip -->
    <section class="trust-strip-section" aria-label="Systems Built and Deployed For">
      <div class="container">
        <div class="trust-strip-inner reveal-on-scroll">
          <span class="trust-strip-label">
            <i class="fa-solid fa-shield-halved"></i> Systems Built &amp; Deployed For
          </span>
          <div class="trust-badges-track">
            <span class="trust-pill"><i class="fa-solid fa-boxes-stacked"></i> Sakwa Canneries &amp; Exports</span>
            <span class="trust-pill"><i class="fa-solid fa-warehouse"></i> Dhanesha Distributors</span>
            <span class="trust-pill"><i class="fa-solid fa-graduation-cap"></i> NVTI Baddegama</span>
            <span class="trust-pill"><i class="fa-solid fa-layer-group"></i> i-Panel Baddegama</span>
            <span class="trust-pill"><i class="fa-solid fa-book-open"></i> Zenith Academy</span>
            <span class="trust-pill"><i class="fa-solid fa-bag-shopping"></i> Bloomy Haven</span>
            <span class="trust-pill"><i class="fa-solid fa-chart-line"></i> ScholarPro</span>
          </div>
        </div>
      </div>
    </section>

    <!-- About Me Bento Section -->
    <section id="about" class="section section-ambient">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// ABOUT THE DEVELOPER</span>
          <h2 class="section-title">Driven By Code. Built For Real Business.</h2>
          <p class="section-desc">
            Engineering reliable web systems, business software, and mobile apps tailored for real-world operations in Sri Lanka and beyond.
          </p>
        </div>

        <div class="bento-about-grid">
          <!-- Bento Left: Portrait Card -->
          <div class="bento-card bento-portrait-card reveal-on-scroll">
            <div class="about-portrait-card">
              <picture>
                <source srcset="assets/images/sahashra_portrait.webp" type="image/webp">
                <img src="assets/images/sahashra_portrait.jpg" alt="<?php echo htmlspecialchars($hero['name'] ?? 'Sahashra Janith'); ?> Portrait" class="about-portrait-img" loading="lazy" width="850" height="1050" decoding="async" />
              </picture>
              <div class="portrait-overlay-gradient"></div>

              <div class="portrait-name-tag">
                <h4><?php echo htmlspecialchars($hero['name'] ?? 'Sahashra Janith'); ?></h4>
                <p><?php echo htmlspecialchars($hero['title'] ?? 'Full-Stack Web Developer & Software Engineer'); ?></p>
              </div>
            </div>

            <div class="about-photo-badges">
              <div class="photo-pill-badge">
                <i class="fa-solid fa-location-dot" style="color:var(--accent-cyan);"></i>
                <span><?php echo htmlspecialchars($hero['location'] ?? 'Galle, Sri Lanka'); ?></span>
              </div>
              <div class="photo-pill-badge">
                <i class="fa-solid fa-building" style="color:var(--accent-emerald);"></i>
                <span>Mr.Link Technology</span>
              </div>
            </div>
          </div>

          <!-- Bento Right Column -->
          <div class="bento-right-stack">
            <!-- Bio & Quick Facts Card -->
            <div class="bento-card bento-bio-card reveal-on-scroll">
              <h3 class="about-heading">
                Hi, I'm <span style="color:var(--accent-cyan);"><?php echo htmlspecialchars($hero['name'] ?? 'Sahashra Janith'); ?></span> 👋
              </h3>

              <p class="about-text">
                <?php echo htmlspecialchars($hero['about_text_1'] ?? ''); ?>
              </p>

              <p class="about-text">
                <?php echo htmlspecialchars($hero['about_text_2'] ?? ''); ?>
              </p>

              <div class="about-info-grid">
                <div class="info-pill">
                  <span class="info-label">Full Name</span>
                  <span class="info-val">Sahashra Janith Damsara</span>
                </div>
                <div class="info-pill">
                  <span class="info-label">Core Stack</span>
                  <span class="info-val">PHP, MySQL, JS, Flutter, Java</span>
                </div>
                <div class="info-pill">
                  <span class="info-label">Specialty</span>
                  <span class="info-val">WMS, POS, LMS &amp; Mobile Apps</span>
                </div>
                <div class="info-pill">
                  <span class="info-label">Availability</span>
                  <span class="info-val" style="color:var(--accent-emerald); font-weight:700;"><?php echo htmlspecialchars($hero['availability'] ?? 'Available for Hire'); ?></span>
                </div>
              </div>

              <!-- Stats Bar -->
              <div class="about-stats-bar">
                <?php foreach ($hero['stats'] ?? [] as $st): ?>
                  <div class="stat-item">
                    <div class="stat-num"><?php echo htmlspecialchars($st['num']); ?></div>
                    <div class="stat-lbl"><?php echo htmlspecialchars($st['label']); ?></div>
                  </div>
                <?php endforeach; ?>
              </div>

              <div style="margin-top:24px;">
                <a href="#contact" class="btn-primary">
                  <span>Start A Project With Me</span>
                  <i class="fa-solid fa-paper-plane"></i>
                </a>
              </div>
            </div>

            <!-- Clean 2-Card Credentials Row (Zero Repetition, Zero Orphan Cards) -->
            <div class="bento-credentials-row">
              <div class="bento-card credential-card reveal-on-scroll">
                <div class="card-icon-wrapper" style="background: rgba(0, 242, 254, 0.12); border-color: rgba(0, 242, 254, 0.4);">
                  <i class="fa-solid fa-award" style="font-size:1.3rem; color:var(--accent-cyan);"></i>
                </div>
                <div>
                  <h3>NVQ Level 4 — Software Dev</h3>
                  <p>Nationally certified in software engineering principles, OOP, relational databases, and full-stack application development.</p>
                </div>
              </div>

              <div class="bento-card credential-card reveal-on-scroll">
                <div class="card-icon-wrapper" style="background: rgba(56, 189, 248, 0.12); border-color: rgba(56, 189, 248, 0.4);">
                  <i class="fa-solid fa-graduation-cap" style="font-size:1.3rem; color:#38bdf8;"></i>
                </div>
                <div>
                  <h3>Diploma in ICT (NVTI)</h3>
                  <p>Completed Diploma in Information &amp; Communication Technology from the National Vocational Training Institute (NVTI).</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Dedicated Services Section (What I Can Build For You) -->
    <section id="services" class="section section-tinted">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// SERVICES &amp; SOLUTIONS</span>
          <h2 class="section-title">What I Can Build For You</h2>
          <p class="section-desc">
            Production-tested software engineered for speed, reliability, and day-to-day operational clarity.
          </p>
        </div>

        <div class="services-grid">
          <div class="service-card tilt-card reveal-on-scroll">
            <div class="card-icon-wrapper" style="background: rgba(0, 242, 254, 0.12); border-color: rgba(0, 242, 254, 0.4);">
              <i class="fa-solid fa-warehouse" style="font-size:1.35rem; color:var(--accent-cyan);"></i>
            </div>
            <h3>WMS, POS &amp; Inventory</h3>
            <p>Custom warehouse stock control, barcode retail billing with customer credit (ණය පොත), batch tracking, and real-time profit dashboards.</p>
            <span class="service-tag">Enterprise Ready</span>
          </div>

          <div class="service-card tilt-card reveal-on-scroll">
            <div class="card-icon-wrapper" style="background: rgba(168, 85, 247, 0.12); border-color: rgba(168, 85, 247, 0.4);">
              <i class="fa-solid fa-graduation-cap" style="font-size:1.35rem; color:#a855f7;"></i>
            </div>
            <h3>LMS &amp; Exam Portals</h3>
            <p>Complete learning platforms with timed online examinations, auto-grading, student portals, class fees, and attendance tracking.</p>
            <span class="service-tag">EdTech Specialist</span>
          </div>

          <div class="service-card tilt-card reveal-on-scroll">
            <div class="card-icon-wrapper" style="background: rgba(56, 189, 248, 0.12); border-color: rgba(56, 189, 248, 0.4);">
              <i class="fa-solid fa-cart-shopping" style="font-size:1.35rem; color:#38bdf8;"></i>
            </div>
            <h3>E-Commerce &amp; Web Apps</h3>
            <p>Fast, responsive online stores and custom PHP/MySQL business portals featuring dynamic carts, PayHere checkout, and admin panels.</p>
            <span class="service-tag">Full-Stack Web</span>
          </div>

          <div class="service-card tilt-card reveal-on-scroll">
            <div class="card-icon-wrapper" style="background: rgba(16, 185, 129, 0.12); border-color: rgba(16, 185, 129, 0.4);">
              <i class="fa-solid fa-mobile-screen-button" style="font-size:1.35rem; color:#34d399;"></i>
            </div>
            <h3>Android &amp; Flutter Apps</h3>
            <p>Cross-platform Flutter and native Java Android applications with biometric login, PayHere SDK integration, and REST API sync.</p>
            <span class="service-tag">Mobile Engineering</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Work Experience & Career History Timeline (Dynamically Rendered) -->
    <section id="experience" class="section section-ambient">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// CAREER HISTORY &amp; WORK EXPERIENCE</span>
          <h2 class="section-title">Professional Experience</h2>
          <p class="section-desc">
            Hands-on software engineering roles delivering production web applications, enterprise inventory platforms, and client solutions.
          </p>
        </div>

        <div class="timeline-wrapper">
          <?php foreach ($experience as $idx => $exp): ?>
            <?php
              $isActive = (stripos($exp['status'] ?? '', 'Active') !== false || stripos($exp['period'] ?? '', 'Present') !== false);
              $roleClass = $isActive ? 'active-role' : 'intern-role';
              $dotClass = $isActive ? 'timeline-dot-active' : 'timeline-dot-completed';
              $companyIcon = $idx === 0 ? 'fa-solid fa-building' : 'fa-solid fa-boxes-stacked';
              $iconColor = $idx === 0 ? 'var(--accent-cyan)' : 'var(--accent-emerald)';
            ?>
            <div class="timeline-card reveal-on-scroll">
              <div class="timeline-badge-year">
                <span class="<?php echo $dotClass; ?>"></span>
                <span><?php echo htmlspecialchars($exp['period'] ?? ''); ?></span>
              </div>
              <div class="timeline-content">
                <div class="timeline-header">
                  <div>
                    <h3 class="timeline-role"><?php echo htmlspecialchars($exp['role'] ?? ''); ?></h3>
                    <div class="timeline-company">
                      <i class="<?php echo $companyIcon; ?>" style="color:<?php echo $iconColor; ?>;"></i>
                      <?php echo htmlspecialchars($exp['company'] ?? ''); ?>
                    </div>
                  </div>
                  <span class="role-type-badge <?php echo $roleClass; ?>"><?php echo htmlspecialchars($exp['type'] ?? ''); ?></span>
                </div>
                <p class="timeline-desc">
                  <?php echo htmlspecialchars($exp['desc'] ?? ''); ?>
                </p>
                <?php if (!empty($exp['highlights']) && is_array($exp['highlights'])): ?>
                  <ul class="timeline-highlights">
                    <?php foreach ($exp['highlights'] as $hl): ?>
                      <li><i class="fa-solid fa-check"></i> <span><?php echo htmlspecialchars($hl); ?></span></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <?php if (!empty($exp['technologies']) && is_array($exp['technologies'])): ?>
                  <div class="timeline-tags">
                    <?php foreach ($exp['technologies'] as $tech): ?>
                      <span class="tag"><?php echo htmlspecialchars($tech); ?></span>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Tech Stack Matrix -->
    <section id="skills" class="section section-tinted">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// TECHNICAL ARSENAL</span>
          <h2 class="section-title">Tech Stack &amp; Skill Matrix</h2>
          <p class="section-desc">
            Core technologies I use to architect scalable backends, responsive web UIs, and Android/Flutter mobile apps.
          </p>
        </div>

        <div id="skills-filter" class="skills-filter reveal-on-scroll"></div>
        <div id="skills-grid" class="skills-grid reveal-on-scroll"></div>
      </div>
    </section>

    <!-- Real Live Projects Showcase -->
    <section id="projects" class="section section-ambient">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// DEPLOYED PORTFOLIO</span>
          <h2 class="section-title">Featured Live Systems &amp; Apps</h2>
          <p class="section-desc">
            Explore real-world warehouse &amp; POS software, LMS &amp; exam portals, e-commerce platforms, and mobile apps.
          </p>
        </div>

        <div class="skills-filter project-filters-wrapper reveal-on-scroll">
          <button class="filter-btn project-filter-btn active" data-filter="all">
            <i class="fa-solid fa-layer-group"></i>
            <span>All Projects</span>
            <span class="filter-count" data-count="all"><?php echo $catCounts['all']; ?></span>
          </button>
          <button class="filter-btn project-filter-btn" data-filter="enterprise">
            <i class="fa-solid fa-warehouse"></i>
            <span>WMS &amp; POS</span>
            <span class="filter-count" data-count="enterprise"><?php echo $catCounts['enterprise']; ?></span>
          </button>
          <button class="filter-btn project-filter-btn" data-filter="fullstack">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>LMS &amp; Education</span>
            <span class="filter-count" data-count="fullstack"><?php echo $catCounts['fullstack']; ?></span>
          </button>
          <button class="filter-btn project-filter-btn" data-filter="ecom">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>E-Commerce</span>
            <span class="filter-count" data-count="ecom"><?php echo $catCounts['ecom']; ?></span>
          </button>
          <button class="filter-btn project-filter-btn" data-filter="mobile">
            <i class="fa-brands fa-android"></i>
            <span>Mobile Apps</span>
            <span class="filter-count" data-count="mobile"><?php echo $catCounts['mobile']; ?></span>
          </button>
        </div>

        <div id="projects-grid" class="projects-grid reveal-on-scroll"></div>
      </div>
    </section>

    <!-- Developer CLI Terminal -->
    <section id="terminal" class="section section-tinted">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// INTERACTIVE CLI INTERFACE</span>
          <h2 class="section-title">Sahashra's CLI Terminal</h2>
          <p class="section-desc">
            Type commands or click a shortcut below to inspect my profile, tech stack, deployed systems, or switch site themes.
          </p>
        </div>

        <div class="terminal-wrapper reveal-on-scroll">
          <div class="terminal-header">
            <div class="terminal-buttons">
              <span class="terminal-btn btn-close"></span>
              <span class="terminal-btn btn-min"></span>
              <span class="terminal-btn btn-max"></span>
            </div>
            <div class="terminal-title">sahashra@dev: ~/portfolio (zsh)</div>
            <div style="font-size:0.75rem; color:var(--text-dim); font-family:var(--font-mono);">v3.0</div>
          </div>

          <div id="terminal-body" class="terminal-body">
            <div class="terminal-line"><span class="terminal-success">Welcome to SAHASHRA JANITH Developer Terminal v3.0</span></div>
            <div class="terminal-line">Type <span class="terminal-accent">'help'</span> to view available commands, or click a quick button below.</div>
          </div>

          <div class="terminal-quick-actions">
            <button class="term-action-btn" data-cmd="help"><i class="fa-solid fa-circle-question"></i> help</button>
            <button class="term-action-btn" data-cmd="about"><i class="fa-solid fa-user"></i> about</button>
            <button class="term-action-btn" data-cmd="skills"><i class="fa-solid fa-code"></i> skills</button>
            <button class="term-action-btn" data-cmd="projects"><i class="fa-solid fa-folder-open"></i> projects</button>
            <button class="term-action-btn" data-cmd="contact"><i class="fa-solid fa-envelope"></i> contact</button>
            <button class="term-action-btn" data-cmd="clear"><i class="fa-solid fa-trash-can"></i> clear</button>
          </div>

          <div style="padding:14px 20px; background:#0b0f17; border-top:1px solid rgba(255,255,255,0.08);">
            <div class="terminal-input-row">
              <span class="prompt-user" style="color:var(--accent-cyan); font-family:var(--font-mono); font-weight:600;">sahashra@dev</span>:<span class="prompt-dir" style="color:#a78bfa; font-family:var(--font-mono);">~/portfolio$</span>
              <input type="text" id="terminal-input" class="terminal-input" placeholder="Type command here (e.g. 'projects' or 'theme emerald')..." autocomplete="off" spellcheck="false" />
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Me Section -->
    <section id="contact" class="section section-ambient">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <span class="section-subtitle">// DIRECT CHANNEL</span>
          <h2 class="section-title">Let's Build Something Exceptional</h2>
          <p class="section-desc">
            Need a custom WMS/POS system, LMS portal, e-commerce store, or mobile app? Reach out directly and let's discuss your project.
          </p>
        </div>

        <div class="contact-grid">
          <div class="contact-info-column reveal-on-scroll">
            <div class="contact-card contact-info-panel">
              <h3 class="contact-panel-title">
                <i class="fa-solid fa-paper-plane" style="color:var(--accent-cyan);"></i> Get In Touch
              </h3>
              <p class="contact-panel-desc">
                Open for custom software projects, freelance contracts, and full-stack engineering opportunities.
              </p>

              <div class="contact-info-list">
                <div class="contact-info-item">
                  <div class="contact-icon">
                    <i class="fa-solid fa-envelope"></i>
                  </div>
                  <div class="contact-info-details">
                    <span class="info-item-label">Direct Email</span>
                    <a href="mailto:<?php echo htmlspecialchars($hero['email'] ?? 'sahashrajanith@gmail.com'); ?>" class="info-item-link">
                      <?php echo htmlspecialchars($hero['email'] ?? 'sahashrajanith@gmail.com'); ?>
                    </a>
                  </div>
                </div>

                <div class="contact-info-item">
                  <div class="contact-icon">
                    <i class="fa-brands fa-whatsapp"></i>
                  </div>
                  <div class="contact-info-details">
                    <span class="info-item-label">WhatsApp Inquiry</span>
                    <a href="<?php echo htmlspecialchars($hero['whatsapp'] ?? 'https://wa.me/94773093941'); ?>" target="_blank" rel="noopener noreferrer" class="info-item-link">
                      <?php echo htmlspecialchars($hero['phone'] ?? '+94 77 309 3941'); ?>
                    </a>
                  </div>
                </div>

                <div class="contact-info-item">
                  <div class="contact-icon">
                    <i class="fa-solid fa-location-dot"></i>
                  </div>
                  <div class="contact-info-details">
                    <span class="info-item-label">Location</span>
                    <span class="info-item-value"><?php echo htmlspecialchars($hero['location'] ?? 'Galle, Sri Lanka'); ?></span>
                  </div>
                </div>

                <div class="contact-info-item">
                  <div class="contact-icon">
                    <i class="fa-solid fa-circle-check"></i>
                  </div>
                  <div class="contact-info-details">
                    <span class="info-item-label">Work Status</span>
                    <span class="info-item-value" style="color:var(--accent-emerald); font-weight:700;">
                      <?php echo htmlspecialchars($hero['availability'] ?? 'Available for Hire'); ?>
                    </span>
                  </div>
                </div>
              </div>

              <div class="contact-social-bar">
                <span class="social-bar-label">Connect on Socials:</span>
                <div class="social-icon-group">
                  <a href="<?php echo htmlspecialchars($hero['github'] ?? 'https://github.com/sahashrajanith'); ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="GitHub Profile">
                    <i class="fa-brands fa-github"></i>
                  </a>
                  <a href="<?php echo htmlspecialchars($hero['linkedin'] ?? 'https://www.linkedin.com/in/sahashra-janith-6422353a1'); ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="LinkedIn Profile">
                    <i class="fa-brands fa-linkedin"></i>
                  </a>
                  <a href="<?php echo htmlspecialchars($hero['whatsapp'] ?? 'https://wa.me/94773093941'); ?>" target="_blank" rel="noopener noreferrer" class="social-btn" title="WhatsApp Direct">
                    <i class="fa-brands fa-whatsapp"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <div class="contact-form-column reveal-on-scroll">
            <div class="contact-card">
              <form id="contact-form" class="contact-form">
                <!-- Anti-Spam Honeypot Field -->
                <div style="display:none !important; visibility:hidden; opacity:0; position:absolute; left:-9999px;" aria-hidden="true">
                  <label for="website_hp">Leave this blank</label>
                  <input type="text" id="website_hp" name="website_hp" tabindex="-1" autocomplete="off" />
                </div>

                <div class="form-group">
                  <label for="contact-name" class="form-label">Your Full Name</label>
                  <input type="text" id="contact-name" name="name" required placeholder="Kasun Perera" class="form-input" />
                </div>

                <div class="form-group">
                  <label for="contact-email" class="form-label">Your Email Address</label>
                  <input type="email" id="contact-email" name="email" required placeholder="kasun@company.lk" class="form-input" />
                </div>

                <div class="form-group">
                  <label for="contact-subject" class="form-label">Subject</label>
                  <input type="text" id="contact-subject" name="subject" required placeholder="WMS / POS / LMS / Mobile App Inquiry" class="form-input" />
                </div>

                <div class="form-group">
                  <label for="contact-message" class="form-label">Your Message</label>
                  <textarea id="contact-message" name="message" required placeholder="Tell me about your project requirements, timeline, or goals..." rows="5" class="form-textarea"></textarea>
                </div>

                <button type="submit" id="contact-submit-btn" class="btn-primary btn-full">
                  <span>Send Message to Sahashra</span>
                  <i class="fa-solid fa-paper-plane"></i>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- Project Details Modal Popup -->
  <div id="project-modal" class="modal-overlay" role="dialog" aria-modal="true" aria-label="Project Details">
    <div class="modal-card">
      <button id="modal-close" class="modal-close-btn" aria-label="Close modal">
        <i class="fa-solid fa-xmark"></i>
      </button>
      <div id="modal-content-area"></div>
    </div>
  </div>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-main-grid">

        <!-- Column 1: Brand & Bio -->
        <div>
          <a href="#hero" class="brand-logo" style="margin-bottom:16px; display:inline-flex;">
            <span class="logo-text-full">SAHASHRA<span style="color:var(--accent-cyan)">.JANITH</span></span>
          </a>
          <p style="color:var(--text-muted); font-size:0.9rem; line-height:1.6; margin-bottom:20px;">
            Full-Stack Software Engineer building enterprise WMS &amp; POS systems, LMS &amp; exam portals, e-commerce stores, and Flutter/Android mobile apps.
          </p>
          <div style="display:flex; gap:12px;">
            <a href="<?php echo htmlspecialchars($hero['github'] ?? 'https://github.com/sahashrajanith'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="GitHub"><i class="fa-brands fa-github"></i></a>
            <a href="<?php echo htmlspecialchars($hero['linkedin'] ?? 'https://www.linkedin.com/in/sahashra-janith-6422353a1'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
            <a href="mailto:<?php echo htmlspecialchars($hero['email'] ?? 'sahashrajanith@gmail.com'); ?>" class="icon-btn" title="Email"><i class="fa-solid fa-envelope"></i></a>
            <a href="<?php echo htmlspecialchars($hero['whatsapp'] ?? 'https://wa.me/94773093941'); ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          </div>
        </div>

        <!-- Column 2: Quick Links (Consistent with Header & Mobile Drawer) -->
        <div>
          <div class="footer-col-title"><i class="fa-solid fa-compass"></i> Navigation</div>
          <ul class="footer-links-list">
            <li class="footer-link-item"><a href="#hero">✦ Home</a></li>
            <li class="footer-link-item"><a href="#about">✦ About</a></li>
            <li class="footer-link-item"><a href="#services">✦ Services</a></li>
            <li class="footer-link-item"><a href="#experience">✦ Experience</a></li>
            <li class="footer-link-item"><a href="#skills">✦ Skills</a></li>
            <li class="footer-link-item"><a href="#projects">✦ Projects</a></li>
            <li class="footer-link-item"><a href="#terminal">✦ Terminal</a></li>
            <li class="footer-link-item"><a href="#contact">✦ Contact</a></li>
          </ul>
        </div>

        <!-- Column 3: Core Services -->
        <div>
          <div class="footer-col-title"><i class="fa-solid fa-code-merge"></i> Services</div>
          <ul class="footer-links-list">
            <li class="footer-link-item"><a href="#services">✦ WMS, POS &amp; Inventory</a></li>
            <li class="footer-link-item"><a href="#services">✦ LMS &amp; Exam Portals</a></li>
            <li class="footer-link-item"><a href="#services">✦ E-Commerce Web Stores</a></li>
            <li class="footer-link-item"><a href="#services">✦ Android &amp; Flutter Apps</a></li>
            <li class="footer-link-item"><a href="#services">✦ Custom PHP &amp; MySQL APIs</a></li>
          </ul>
        </div>

        <!-- Column 4: Direct Contact -->
        <div>
          <div class="footer-col-title"><i class="fa-solid fa-paper-plane"></i> Direct Channel</div>
          <p style="color:var(--text-muted); font-size:0.88rem; margin-bottom:12px;">
            <i class="fa-solid fa-envelope" style="color:var(--accent-cyan);"></i> <?php echo htmlspecialchars($hero['email'] ?? 'sahashrajanith@gmail.com'); ?>
          </p>
          <p style="color:var(--text-muted); font-size:0.88rem; margin-bottom:12px;">
            <i class="fa-brands fa-whatsapp" style="color:#34d399;"></i> <?php echo htmlspecialchars($hero['phone'] ?? '+94 77 309 3941'); ?>
          </p>
          <p style="color:var(--text-muted); font-size:0.88rem; margin-bottom:16px;">
            <i class="fa-solid fa-location-dot" style="color:var(--accent-cyan);"></i> <?php echo htmlspecialchars($hero['location'] ?? 'Galle, Sri Lanka'); ?>
          </p>
          <div style="background:rgba(0,242,254,0.06); border:1px solid rgba(0,242,254,0.3); border-radius:10px; padding:12px; font-size:0.82rem; color:var(--text-main);">
            <div style="display:flex; align-items:center; gap:8px; font-weight:700; color:var(--accent-cyan); margin-bottom:4px;">
              <span style="width:8px; height:8px; background:#34d399; border-radius:50%; display:inline-block; box-shadow:0 0 10px #34d399;"></span> <?php echo htmlspecialchars($hero['availability'] ?? 'Available for Hire'); ?>
            </div>
            Open for freelance projects &amp; software development contracts.
          </div>
        </div>

      </div>

      <!-- Bottom Copyright -->
      <div class="footer-bottom-bar" style="justify-content:center; text-align:center;">
        <div style="font-size:0.85rem; color:var(--text-dim);">
          &copy; <?php echo date('Y'); ?> <strong>Sahashra Janith Damsara</strong>. All rights reserved.
        </div>
      </div>
    </div>
  </footer>

  <!-- Application Scripts (Local Lucide to avoid CDN ORB block) -->
  <script>
    window.portfolioData = <?php echo json_encode($publicPortfolio, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
  </script>
  <script src="js/lucide.min.js" defer></script>
  <script src="js/audio.js?v=4.0" defer></script>
  <script src="js/terminal.js?v=4.0" defer></script>
  <script src="js/skills.js?v=4.0" defer></script>
  <script src="js/projects.js?v=4.0" defer></script>
  <script src="js/app.js?v=4.0" defer></script>

  <!-- Desktop-Only Three.js Background Particles (Eliminates 600KB+ on Mobile) -->
  <script>
    if (window.innerWidth >= 768) {
      window.addEventListener('load', function() {
        var tScript = document.createElement('script');
        tScript.src = 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js';
        tScript.defer = true;
        tScript.onload = function() {
          var sScript = document.createElement('script');
          sScript.src = 'js/threeScene.js';
          sScript.defer = true;
          document.body.appendChild(sScript);
        };
        document.body.appendChild(tScript);
      });
    }
  </script>
</body>
</html>
