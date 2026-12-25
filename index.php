<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';

// Ambil data dinamis
$settings = get_all_settings();
$skills = get_all_skills();
$projects = get_all_projects(true);

// Kategori unik untuk tombol filter proyek
$categories = ['all' => 'All'];
$categoryLabels = [
    'web' => 'Web App',
    'ai' => 'AI / Data',
    'mobile' => 'Mobile App',
    'ui' => 'UI/UX Design',
    'other' => 'Other'
];
foreach ($projects as $p) {
    $cat = strtolower(trim($p['category']));
    if (!empty($cat) && !isset($categories[$cat])) {
        $categories[$cat] = $categoryLabels[$cat] ?? ucfirst($cat);
    }
}

// Format brand
$brandName = $settings['brand_name'] ?? 'rifan.';
$brandMark = $settings['brand_mark'] ?? 'R';
$heroRoles = $settings['hero_roles'] ?? 'Web Developer, Full Stack Developer, Problem Solver';
$rolesArr = array_map('trim', explode(',', $heroRoles));
$firstRole = !empty($rolesArr[0]) ? $rolesArr[0] : 'Web Developer';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#090909">
  <meta name="description" content="<?= e($settings['meta_description'] ?? 'Portofolio Rifansyah — Web Developer & Full Stack Developer.') ?>">
  <title><?= e($settings['site_title'] ?? 'Rifansyah — Web Developer Portfolio') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="scroll-progress" id="scrollProgress"></div>
  <div class="nav-overlay" id="navOverlay"></div>
  <div class="ambient ambient-one"></div><div class="ambient ambient-two"></div>

  <header class="header" id="top">
    <nav class="nav container" aria-label="Navigasi utama">
      <a class="brand" href="#home" aria-label="Beranda">
        <span class="brand-mark"><?= e($brandMark) ?></span>
        <span><?= e(rtrim($brandName, '.')) ?><span class="gold">.</span></span>
      </a>
      <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <div class="nav-links" id="navLinks">
        <a class="nav-link active" href="#home">Home</a>
        <a class="nav-link" href="#about">About</a>
        <a class="nav-link" href="#skills">Skills</a>
        <a class="nav-link" href="#projects">Projects</a>
        <a class="nav-link" href="#contact">Contact</a>
        <a class="nav-cta" href="#contact">Let’s Talk <span>↗</span></a>
      </div>
    </nav>
  </header>

  <main>
    <!-- HERO SECTION -->
    <section class="hero section container" id="home">
      <div class="hero-copy reveal">
        <div class="eyebrow"><span class="status-dot"></span> <?= e($settings['status_text'] ?? 'AVAILABLE FOR OPPORTUNITIES') ?></div>
        <p class="overline"><?= e($settings['hero_overline'] ?? "HELLO, I'M") ?></p>
        <h1><?= e($settings['hero_name'] ?? 'Rifansyah') ?><span class="gold">.</span></h1>
        <h2>I'm a <span class="typing gold" id="typingText" data-roles="<?= e($heroRoles) ?>"><?= e($firstRole) ?></span><span class="cursor">|</span></h2>
        <p class="hero-description"><?= nl2br(e($settings['hero_description'] ?? '')) ?></p>
        <div class="hero-actions">
          <a class="btn btn-gold" href="#projects">Explore My Work <span>↗</span></a>
          <a class="btn btn-outline" href="#contact">Contact Me</a>
        </div>
        <div class="hero-socials">
          <?php if (!empty($settings['hero_github'])): ?>
            <a href="<?= e(format_link_url($settings['hero_github'])) ?>" target="_blank" rel="noreferrer" aria-label="GitHub">GH</a>
          <?php endif; ?>
          <?php if (!empty($settings['hero_linkedin'])): ?>
            <a href="<?= e(format_link_url($settings['hero_linkedin'])) ?>" target="_blank" rel="noreferrer" aria-label="LinkedIn">in</a>
          <?php endif; ?>
          <?php if (!empty($settings['hero_email'])): ?>
            <a href="<?= e(format_link_url($settings['hero_email'])) ?>" aria-label="Email">✉</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="hero-visual reveal reveal-delay">
        <div class="visual-frame">
          <div class="visual-top">
            <span><?= e($settings['hero_year'] ?? 'PORTFOLIO / 2026') ?></span>
            <span class="visual-cross">✳</span>
          </div>
          <?php
          $profilePhoto = $settings['profile_photo'] ?? '';
          $hasProfilePhoto = !empty($profilePhoto) && file_exists(__DIR__ . '/' . $profilePhoto);
          ?>
          <div class="portrait-placeholder<?= $hasProfilePhoto ? ' has-photo' : '' ?>">
            <?php if ($hasProfilePhoto): ?>
              <img src="<?= e($profilePhoto) ?>" alt="<?= e($settings['hero_name'] ?? 'Foto Profil') ?>" class="portrait-photo">
              <div class="portrait-photo-overlay"></div>
            <?php else: ?>
              <div class="portrait-orbit orbit-a"></div>
              <div class="portrait-orbit orbit-b"></div>
              <div class="portrait-initial"><?= e($brandMark) ?><span>.</span></div>
            <?php endif; ?>
            <div class="portrait-caption">
              <span>CREATIVE DEVELOPER</span>
              <strong>Building ideas<br>into reality.</strong>
            </div>
          </div>
          <div class="visual-bottom">
            <span><?= e($settings['hero_location'] ?? 'BASED IN INDONESIA') ?></span>
            <span>01 — <?= sprintf('%02d', count($projects)) ?></span>
          </div>
        </div>
        <div class="floating-note">
          <span class="note-icon">✦</span>
          <span><strong><?= e($settings['note_title'] ?? 'Clean code.') ?></strong><br><?= e($settings['note_subtitle'] ?? 'Meaningful design.') ?></span>
        </div>
      </div>
      <a class="scroll-cue" href="#about"><span></span> SCROLL TO EXPLORE</a>
    </section>

    <!-- STATS SECTION -->
    <section class="stats container reveal">
      <div class="stat">
        <strong data-count="<?= e($settings['stat_projects_count'] ?? count($projects)) ?>"><?= e($settings['stat_projects_count'] ?? count($projects)) ?></strong>
        <span><?= e($settings['stat_projects_label'] ?? 'Featured Projects') ?></span>
      </div>
      <div class="stat">
        <strong data-count="<?= e($settings['stat_tech_count'] ?? '5') ?>"><?= e($settings['stat_tech_count'] ?? '5') ?></strong>
        <span><?= e($settings['stat_tech_label'] ?? 'Technologies') ?></span>
      </div>
      <div class="stat">
        <strong><?= e($settings['stat_curiosity'] ?? '∞') ?></strong>
        <span><?= e($settings['stat_curiosity_label'] ?? 'Curiosity to Learn') ?></span>
      </div>
      <div class="stat">
        <strong><?= e($settings['stat_passion'] ?? '100%') ?></strong>
        <span><?= e($settings['stat_passion_label'] ?? 'Passion to Build') ?></span>
      </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="section container about-section" id="about">
      <div class="section-heading reveal">
        <p class="overline"><?= e($settings['about_overline'] ?? 'GET TO KNOW ME') ?></p>
        <h2><?= e($settings['about_title'] ?? 'About') ?> <span class="gold">Me</span></h2>
      </div>
      <div class="about-grid">
        <div class="about-lead reveal">
          <span class="quote-mark">“</span>
          <p class="about-statement"><?= e($settings['about_statement'] ?? 'I turn complex problems into simple digital experiences.') ?></p>
        </div>
        <div class="about-copy reveal reveal-delay">
          <p><?= nl2br(e($settings['about_p1'] ?? '')) ?></p>
          <p><?= nl2br(e($settings['about_p2'] ?? '')) ?></p>
          <div class="about-meta">
            <div>
              <span class="meta-label">EDUCATION</span>
              <strong><?= e($settings['about_education'] ?? 'Teknik Informatika') ?></strong>
            </div>
            <div>
              <span class="meta-label">LOCATION</span>
              <strong><?= e($settings['about_location'] ?? 'Indonesia') ?></strong>
            </div>
          </div>
          <a class="text-link" href="#contact">Let's work together <span>↗</span></a>
        </div>
      </div>
    </section>

    <!-- SKILLS SECTION -->
    <section class="section container" id="skills">
      <div class="section-heading reveal">
        <p class="overline">WHAT I WORK WITH</p>
        <h2>Skills & <span class="gold">Tools</span></h2>
        <p class="section-subtitle">Teknologi yang saya gunakan untuk membangun dan mengembangkan solusi digital.</p>
      </div>
      <div class="skills-grid">
        <?php foreach ($skills as $i => $skill): ?>
          <article class="skill-card reveal <?= ($i % 2 === 1) ? 'reveal-delay' : '' ?>">
            <span class="skill-symbol"><?= e($skill['symbol'] ?: '⌘') ?></span>
            <h3><?= e($skill['category']) ?></h3>
            <p><?= e($skill['description']) ?></p>
            <div class="skill-line"><span style="width:<?= intval($skill['percentage']) ?>%"></span></div>
          </article>
        <?php endforeach; ?>
      </div>
      <p class="skill-note">* Daftar teknologi dan tingkat penguasaan dapat disesuaikan dengan kemampuan aktual.</p>
    </section>

    <!-- PROJECTS SECTION -->
    <section class="section container projects-section" id="projects">
      <div class="projects-heading reveal">
        <div class="section-heading">
          <p class="overline">SELECTED WORKS</p>
          <h2>Featured <span class="gold">Projects</span></h2>
          <p class="section-subtitle">Beberapa proyek yang merepresentasikan proses belajar dan kemampuan saya.</p>
        </div>
        <div class="project-filters" role="group" aria-label="Filter proyek">
          <?php foreach ($categories as $catKey => $catName): ?>
            <button class="filter-btn <?= $catKey === 'all' ? 'active' : '' ?>" data-filter="<?= e($catKey) ?>"><?= e($catName) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="project-grid">
        <?php foreach ($projects as $index => $project): 
            $cat = strtolower(trim($project['category']));
            $catLabel = $project['category_label'] ?: sprintf('%02d / %s', $index + 1, strtoupper($cat));
            $tags = !empty($project['tags']) ? array_map('trim', explode(',', $project['tags'])) : [];
            $linkUrl = !empty($project['link_url']) ? format_link_url($project['link_url']) : '#contact';
            $isExternal = (strpos($linkUrl, 'http://') === 0 || strpos($linkUrl, 'https://') === 0);
        ?>
          <article class="project-card reveal <?= ($index % 2 === 1) ? 'reveal-delay' : '' ?>" data-category="<?= e($cat) ?>">
            
            <?php if (!empty($project['image_url']) && file_exists(__DIR__ . '/' . $project['image_url'])): ?>
              <!-- Uploaded Image -->
              <div class="project-image">
                <span class="project-number"><?= e($catLabel) ?></span>
                <img src="<?= e($project['image_url']) ?>" alt="<?= e($project['title']) ?>" class="project-thumb-img">
              </div>
            <?php else: ?>
              <!-- Luxury Vector Fallback Artwork -->
              <?php if ($cat === 'web' || $index % 3 === 0): ?>
                <div class="project-image project-awipari">
                  <span class="project-number"><?= e($catLabel) ?></span>
                  <div class="mock-window">
                    <div class="mock-bar"><i></i><i></i><i></i></div>
                    <div class="mock-content">
                      <div class="mock-sidebar"></div>
                      <div class="mock-main">
                        <b></b><b></b>
                        <div class="mock-boxes"><i></i><i></i><i></i></div>
                        <div class="mock-row"></div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php elseif ($index % 3 === 1): ?>
                <div class="project-image project-shopee">
                  <span class="project-number"><?= e($catLabel) ?></span>
                  <div class="chart-art">
                    <div class="chart-title"><?= strtoupper(substr($project['title'], 0, 16)) ?></div>
                    <div class="chart-bars">
                      <i style="height:48%"></i><i style="height:78%"></i><i style="height:58%"></i>
                      <i style="height:92%"></i><i style="height:68%"></i><i style="height:40%"></i>
                    </div>
                    <div class="chart-labels"><span>Metric 1</span><span>Metric 2</span><span>Metric 3</span></div>
                  </div>
                </div>
              <?php else: ?>
                <div class="project-image project-fabric">
                  <span class="project-number"><?= e($catLabel) ?></span>
                  <div class="fabric-art">
                    <div class="fabric-scan"></div>
                    <div class="scan-label">
                      <span>PROJECT PREVIEW</span>
                      <strong><?= strtoupper(substr($project['title'], 0, 15)) ?></strong>
                      <small>LUXURY BLACK & GOLD</small>
                    </div>
                  </div>
                </div>
              <?php endif; ?>
            <?php endif; ?>

            <div class="project-info">
              <div>
                <h3><?= e($project['title']) ?></h3>
                <p><?= e($project['subtitle']) ?></p>
              </div>
              <a href="<?= e($linkUrl) ?>" <?= $isExternal ? 'target="_blank" rel="noreferrer"' : '' ?> class="project-arrow" aria-label="Lihat proyek <?= e($project['title']) ?>">↗</a>
            </div>

            <p class="project-desc"><?= nl2br(e($project['description'])) ?></p>

            <?php if (!empty($tags)): ?>
              <div class="tag-list">
                <?php foreach ($tags as $tag): ?>
                  <span><?= e($tag) ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

          </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- CONTACT SECTION -->
    <section class="section container contact-section" id="contact">
      <div class="contact-panel reveal">
        <div>
          <p class="overline"><?= e($settings['contact_overline'] ?? 'HAVE A PROJECT IN MIND?') ?></p>
          <h2><?= nl2br(e($settings['contact_title'] ?? "Let's build something\ngreat together.")) ?></h2>
          <p class="section-subtitle"><?= e($settings['contact_subtitle'] ?? 'Punya ide, peluang kolaborasi, atau ingin berdiskusi? Saya terbuka untuk terhubung.') ?></p>
        </div>
        <?php
        $contactEmail = $settings['contact_email'] ?? 'hello@example.com';
        $contactBtnText = !empty($settings['contact_btn_text']) ? $settings['contact_btn_text'] : 'Get In Touch';
        $rawBtnUrl = !empty($settings['contact_btn_url'])
            ? $settings['contact_btn_url']
            : (!empty($contactEmail) ? $contactEmail : '#contact');
        $contactBtnUrl = format_link_url($rawBtnUrl);
        $isContactExternal = (strpos($contactBtnUrl, 'http://') === 0 || strpos($contactBtnUrl, 'https://') === 0);
        ?>
        <a class="btn btn-gold contact-btn" href="<?= e($contactBtnUrl) ?>"<?= $isContactExternal ? ' target="_blank" rel="noreferrer"' : '' ?>>
          <?= e($contactBtnText) ?> <span>↗</span>
        </a>
        <div class="contact-decoration"><?= e($brandMark) ?><span>.</span></div>
      </div>
      <div class="contact-details">
        <span>EMAIL: <a href="mailto:<?= e($settings['contact_email'] ?? 'hello@example.com') ?>"><?= e($settings['contact_email'] ?? 'hello@example.com') ?></a></span>
        <span>LOCATION: <?= strtoupper(e($settings['about_location'] ?? 'INDONESIA')) ?></span>
        <span>© <span id="year"></span> <?= e($settings['footer_copyright'] ?? 'RIFANSYAH. ALL RIGHTS RESERVED.') ?></span>
      </div>
    </section>
  </main>

  <button class="back-top" id="backTop" aria-label="Kembali ke atas">↑</button>
  <script src="script.js"></script>
</body>
</html>

