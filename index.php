<?php
declare(strict_types=1);

$pageTitle = 'Sarthak Milind Panbude — Data Analyst | AI Developer | AI Web Developer';
$pageDescription = 'Interactive 3D personal portfolio of Sarthak Milind Panbude. Aspiring Data Analyst, AI Developer, and AI Web Developer building intelligent digital experiences.';
$loadThree = true;

require_once __DIR__ . '/includes/header.php';

$projects = get_projects();
$categories = get_project_categories();
?>

<!-- ================= HERO SECTION ================= -->
<section class="hero" aria-label="Introduction">
    <div class="hero-canvas-wrap" aria-hidden="true">
        <canvas id="hero3dCanvas"></canvas>
        <div class="hero-fallback-orb"></div>
    </div>

    <div class="container hero-grid">
        <div class="hero-content">
            <p class="hero-greeting">HELLO, I'M</p>
            <h1 class="hero-name">
                <span class="gradient-text"><?= e($profile['full_name']) ?></span>
            </h1>
            <p class="hero-role"><?= e($profile['role_line']) ?></p>
            <h2 class="hero-headline"><?= e($profile['headline']) ?></h2>
            <p class="hero-desc"><?= e($profile['hero_description']) ?></p>

            <div class="hero-cta-row">
                <a href="projects.php" class="btn btn-primary">
                    Explore My Work
                    <?= icon_svg('arrow-right', 'icon-sm') ?>
                </a>
                <a href="resume.php" class="btn btn-glass">
                    <?= icon_svg('download', 'icon-sm') ?>
                    Download Resume
                </a>
                <a href="contact.php" class="btn btn-ghost">
                    Contact Me
                </a>
            </div>

            <div class="social-row">
                <a class="social-pill" href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn Profile">
                    <?= icon_svg('linkedin', 'icon-sm') ?>
                </a>
                <a class="social-pill" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub Profile">
                    <?= icon_svg('github', 'icon-sm') ?>
                </a>
                <a class="social-pill" href="mailto:<?= e($profile['email']) ?>" aria-label="Send Email">
                    <?= icon_svg('mail', 'icon-sm') ?>
                </a>
            </div>
        </div>

        <div class="hero-visual-panel reveal">
            <div class="hero-profile-card">
                <div class="hero-photo-wrap">
                    <img src="<?= e($profile['photo']) ?>" alt="Portrait of <?= e($profile['full_name']) ?>" loading="eager" width="320" height="368">
                </div>
                <span class="hero-status-badge">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    Open to Internships &amp; Freelance
                </span>
                <p class="hero-card-meta">B.E. Electronics &amp; Computer Engineering • Nashik</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= ABOUT PREVIEW ================= -->
<section class="section" id="about">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>About Me</span>
            <h2 class="section-title">Engineering Student Focused On <span class="gradient-text">Data, AI &amp; Modern Web</span></h2>
        </div>

        <div class="about-split">
            <div class="glass-card reveal">
                <h3 class="card-title">Who I Am</h3>
                <p class="card-text"><?= e($profile['intro']) ?></p>
                <div class="meta-chips">
                    <span class="chip">Nashik, Maharashtra</span>
                    <span class="chip chip-purple">SPPU • B.E. (2026–2029)</span>
                    <span class="chip chip-muted">MSBTE Diploma • 69.31%</span>
                </div>
                <div style="margin-top:24px;">
                    <a href="about.php" class="btn btn-glass btn-sm">
                        Read Full Journey
                        <?= icon_svg('arrow-right', 'icon-xs') ?>
                    </a>
                </div>
            </div>

            <div class="glass-card reveal">
                <h3 class="card-title">Career Goal</h3>
                <p class="card-text"><?= e($profile['career_goal']) ?></p>
                <div class="skill-tags" style="margin-top:22px;">
                    <?php foreach ($profile['languages'] as $lang): ?>
                        <span class="skill-tag"><?= e($lang['name']) ?> <small style="color:var(--text-muted);">• <?= e($lang['level']) ?></small></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="grid-3" style="margin-top:24px;">
            <?php foreach ($profile['interests'] as $interest): ?>
                <article class="glass-card reveal">
                    <div class="icon-box"><?= icon_svg($interest['icon'], 'icon') ?></div>
                    <h3 class="card-title"><?= e($interest['title']) ?></h3>
                    <p class="card-text"><?= e($interest['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= SKILLS SECTION ================= -->
<section class="section" id="skills">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Technical Stack</span>
            <h2 class="section-title">Skills &amp; <span class="gradient-text">Technologies</span></h2>
            <p class="section-subtitle">Tools and platforms I work with across programming, data analytics, generative AI, and web development.</p>
        </div>

        <div class="grid-2">
            <?php foreach ($portfolio['skills'] as $groupName => $group): ?>
                <article class="glass-card reveal">
                    <div class="icon-box"><?= icon_svg($group['icon'], 'icon') ?></div>
                    <h3 class="card-title"><?= e($groupName) ?></h3>
                    <p class="card-text"><?= e($group['description']) ?></p>
                    <div class="skill-tags">
                        <?php foreach ($group['items'] as $skill): ?>
                            <span class="skill-tag"><?= e($skill) ?></span>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= FEATURED PROJECTS ================= -->
<section class="section" id="projects">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Selected Work</span>
            <h2 class="section-title">Featured <span class="gradient-text">Projects</span></h2>
            <p class="section-subtitle">Dynamic project showcase powered by decoupled data architecture—easy to expand without touching the design.</p>
        </div>

        <div class="filter-bar reveal" role="group" aria-label="Filter projects by category">
            <?php foreach ($categories as $idx => $cat): ?>
                <button type="button" class="filter-btn <?= $idx === 0 ? 'active' : '' ?>" data-filter="<?= e($cat) ?>" aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>">
                    <?= e($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="grid-3" id="projectsGrid">
            <?php foreach ($projects as $project): ?>
                <?php
                    $accent = e($project['accent'] ?? 'blue');
                    $glyph = ($project['category'] ?? '') === 'Data Analytics' ? 'bar-chart' : (($project['category'] ?? '') === 'AI & Automation' ? 'sparkles' : 'code');
                ?>
                <article class="glass-card project-card reveal" data-category="<?= e($project['category'] ?? '') ?>">
                    <div class="project-thumb thumb-<?= $accent ?>">
                        <?php if (!empty($project['image'])): ?>
                            <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="thumb-art" aria-hidden="true"></div>
                            <div class="thumb-glyph" aria-hidden="true"><?= icon_svg($glyph, 'icon') ?></div>
                        <?php endif; ?>
                        <span class="project-badge"><?= e($project['category'] ?? 'Project') ?></span>
                    </div>
                    <div class="project-body">
                        <h3 class="card-title"><?= e($project['title']) ?></h3>
                        <p class="card-text"><?= e($project['short_description']) ?></p>
                        <div class="project-tech">
                            <?php foreach (($project['technologies'] ?? []) as $tech): ?>
                                <span class="tech-pill"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="project-actions">
                            <a href="project-detail.php?slug=<?= urlencode((string)$project['slug']) ?>" class="btn btn-sm btn-glass">
                                View Details
                                <?= icon_svg('arrow-up-right', 'icon-xs') ?>
                            </a>
                            <?php if (!empty($project['github_url'])): ?>
                                <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="GitHub repository for <?= e($project['title']) ?>" style="width:36px;height:36px;">
                                    <?= icon_svg('github', 'icon-xs') ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p id="projectsEmpty" class="card-text" hidden style="text-align:center; padding:32px 0;">
            No projects in this category yet—new AI &amp; Automation builds are coming soon.
        </p>

        <div style="margin-top:34px; text-align:center;" class="reveal">
            <a href="projects.php" class="btn btn-primary">
                Explore Full Gallery
                <?= icon_svg('arrow-right', 'icon-sm') ?>
            </a>
        </div>
    </div>
</section>

<!-- ================= BUILDING THE FUTURE WITH AI ================= -->
<section class="section" id="ai-future">
    <div class="container">
        <div class="future-panel reveal">
            <div class="section-header center" style="margin-bottom:38px;">
                <span class="eyebrow"><span class="eyebrow-dot"></span>AI Innovation Space</span>
                <h2 class="section-title">Building The Future <span class="gradient-text">With AI</span></h2>
                <p class="section-subtitle">Dedicated showcase for upcoming AI web development, chatbot, and workflow automation projects.</p>
            </div>

            <div class="grid-3">
                <?php foreach ($portfolio['ai_future'] as $item): ?>
                    <article class="glass-card" style="background:rgba(7, 11, 28, 0.72);">
                        <div class="icon-box"><?= icon_svg($item['icon'], 'icon') ?></div>
                        <span class="chip chip-purple" style="margin-bottom:12px;"><?= e($item['status']) ?></span>
                        <h3 class="card-title"><?= e($item['title']) ?></h3>
                        <p class="card-text"><?= e($item['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>What I Offer</span>
            <h2 class="section-title">Services &amp; <span class="gradient-text">Capabilities</span></h2>
            <p class="section-subtitle">Helping businesses, startups, and teams build modern websites, insightful dashboards, and practical AI solutions.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($portfolio['services'] as $service): ?>
                <article class="glass-card reveal">
                    <div class="icon-box"><?= icon_svg($service['icon'], 'icon') ?></div>
                    <h3 class="card-title"><?= e($service['title']) ?></h3>
                    <p class="card-text"><?= e($service['description']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= EXPERIENCE & EDUCATION SNAPSHOT ================= -->
<section class="section" id="journey">
    <div class="container">
        <div class="about-split">
            <div class="reveal">
                <div class="section-header" style="margin-bottom:28px;">
                    <span class="eyebrow"><span class="eyebrow-dot"></span>Education</span>
                    <h2 class="section-title">Academic <span class="gradient-text">Timeline</span></h2>
                </div>
                <div class="timeline">
                    <?php foreach ($portfolio['education'] as $edu): ?>
                        <div class="timeline-item">
                            <span class="timeline-dot" aria-hidden="true"></span>
                            <div class="glass-card">
                                <div class="timeline-top">
                                    <div>
                                        <h3 class="card-title" style="margin-bottom:4px;"><?= e($edu['degree']) ?> — <?= e($edu['field']) ?></h3>
                                        <p class="timeline-org"><?= e($edu['institution']) ?></p>
                                    </div>
                                    <span class="chip"><?= e($edu['period']) ?></span>
                                </div>
                                <div class="meta-chips" style="margin-top:10px;">
                                    <span class="chip chip-muted"><?= e($edu['board']) ?></span>
                                    <?php if (!empty($edu['score'])): ?>
                                        <span class="chip chip-purple"><?= e($edu['score']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="reveal">
                <div class="section-header" style="margin-bottom:28px;">
                    <span class="eyebrow"><span class="eyebrow-dot"></span>Experience</span>
                    <h2 class="section-title">Internships &amp; <span class="gradient-text">Training</span></h2>
                </div>
                <div class="timeline">
                    <?php foreach (array_slice($portfolio['experience'], 0, 2) as $exp): ?>
                        <div class="timeline-item">
                            <span class="timeline-dot" aria-hidden="true"></span>
                            <div class="glass-card">
                                <div class="timeline-top">
                                    <div>
                                        <h3 class="card-title" style="margin-bottom:4px;"><?= e($exp['role']) ?></h3>
                                        <p class="timeline-org"><?= e($exp['company']) ?></p>
                                    </div>
                                    <span class="chip"><?= e($exp['period']) ?></span>
                                </div>
                                <?php if (!empty($exp['highlights'])): ?>
                                    <ul class="timeline-list">
                                        <?php foreach ($exp['highlights'] as $line): ?>
                                            <li><?= e($line) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="margin-top:20px; padding-left:34px;">
                    <a href="about.php#experience" class="btn btn-glass btn-sm">
                        View All 4 Experiences
                        <?= icon_svg('arrow-right', 'icon-xs') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= CERTIFICATIONS ================= -->
<section class="section" id="certifications">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Credentials</span>
            <h2 class="section-title">Certifications &amp; <span class="gradient-text">Achievements</span></h2>
        </div>

        <div class="grid-3">
            <?php foreach ($portfolio['certifications'] as $cert): ?>
                <article class="glass-card cert-card reveal">
                    <div class="cert-meta">
                        <div class="icon-box" style="margin-bottom:0; width:42px; height:42px;"><?= icon_svg('award', 'icon-sm') ?></div>
                        <span class="chip chip-muted"><?= e($cert['year']) ?></span>
                    </div>
                    <h3 class="card-title" style="margin-top:10px;"><?= e($cert['title']) ?></h3>
                    <p class="card-text"><?= e($cert['issuer']) ?></p>
                    <div class="cert-footer">
                        <?php if (!empty($cert['verify_url'])): ?>
                            <a href="<?= e($cert['verify_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--electric);">Verify Credential ↗</a>
                        <?php else: ?>
                            <span>Category: <?= e($cert['category']) ?></span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ================= CTA BANNER ================= -->
<section class="section section-compact">
    <div class="container">
        <div class="cta-banner reveal">
            <span class="eyebrow" style="margin-bottom:16px;"><span class="eyebrow-dot"></span>Let's Build Together</span>
            <h2>Have an Idea, Project or <span class="gradient-text">Opportunity?</span></h2>
            <p>Whether you're hiring for data analytics, looking for an AI-powered website, or want to collaborate on a practical project, I'd love to connect.</p>
            <div class="hero-cta-row" style="justify-content:center; margin-bottom:0;">
                <a href="contact.php" class="btn btn-primary">
                    Start a Conversation
                    <?= icon_svg('arrow-right', 'icon-sm') ?>
                </a>
                <a href="mailto:<?= e($profile['email']) ?>" class="btn btn-glass">
                    <?= icon_svg('mail', 'icon-sm') ?>
                    <?= e($profile['email']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
