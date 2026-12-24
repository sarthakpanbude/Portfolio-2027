<?php
declare(strict_types=1);

$pageTitle = 'About — Sarthak Milind Panbude';
$pageDescription = 'Learn about Sarthak Milind Panbude: education timeline, technical skills, internship experiences, certifications, and career goals.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>About Me</span>
        <h1 class="page-title">Building Practical <span class="gradient-text">Data &amp; AI Solutions</span></h1>
        <p class="section-subtitle" style="max-width:720px;"><?= e($profile['cv_summary']) ?></p>
    </div>
</section>

<section class="section section-compact">
    <div class="container">
        <div class="about-split">
            <div class="glass-card reveal" style="display:flex; gap:24px; align-items:center; flex-wrap:wrap;">
                <img src="<?= e($profile['photo']) ?>" alt="<?= e($profile['full_name']) ?>" style="width:150px; height:172px; border-radius:18px; object-fit:cover; object-position:center top; border:1px solid rgba(96,165,250,0.4);">
                <div style="flex:1; min-width:220px;">
                    <h2 class="card-title" style="font-size:1.5rem;"><?= e($profile['full_name']) ?></h2>
                    <p style="color:var(--electric); font-family:var(--font-mono); font-size:0.84rem; margin-bottom:12px;"><?= e($profile['role_line']) ?></p>
                    <p class="card-text"><?= e($profile['intro']) ?></p>
                    <div class="meta-chips">
                        <span class="chip"><?= e($profile['location']) ?></span>
                        <span class="chip chip-muted"><?= e($profile['phone']) ?></span>
                    </div>
                </div>
            </div>

            <div class="glass-card reveal">
                <div class="icon-box"><?= icon_svg('sparkles', 'icon') ?></div>
                <h2 class="card-title">Career Goal &amp; Learning Journey</h2>
                <p class="card-text" style="margin-bottom:14px;"><?= e($profile['career_goal']) ?></p>
                <p class="card-text">Starting with a Diploma in Computer Engineering (MSBTE) and advancing into a B.E. in Electronics and Computer Engineering (SPPU), I continuously explore how SQL, Python, Power BI, and modern Generative AI tools combine to create useful digital products.</p>
                <div class="skill-tags">
                    <?php foreach ($profile['languages'] as $lang): ?>
                        <span class="skill-tag"><?= e($lang['name']) ?> — <?= e($lang['level']) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Education Timeline -->
<section class="section" id="education">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Education</span>
            <h2 class="section-title">Academic <span class="gradient-text">Timeline</span></h2>
        </div>

        <div class="timeline">
            <?php foreach ($portfolio['education'] as $edu): ?>
                <article class="timeline-item reveal">
                    <span class="timeline-dot" aria-hidden="true"></span>
                    <div class="glass-card">
                        <div class="timeline-top">
                            <div>
                                <h3 class="card-title" style="margin-bottom:4px;"><?= e($edu['degree']) ?>: <?= e($edu['field']) ?></h3>
                                <p class="timeline-org"><?= e($edu['institution']) ?></p>
                            </div>
                            <span class="chip"><?= e($edu['period']) ?></span>
                        </div>
                        <p class="card-text"><?= e($edu['note']) ?></p>
                        <div class="meta-chips">
                            <span class="chip chip-muted"><?= e($edu['board']) ?></span>
                            <span class="chip chip-muted"><?= e($edu['status']) ?></span>
                            <?php if (!empty($edu['score'])): ?>
                                <span class="chip chip-purple"><?= e($edu['score']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Experience Timeline -->
<section class="section" id="experience">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Experience</span>
            <h2 class="section-title">Internships &amp; <span class="gradient-text">Training</span></h2>
            <p class="section-subtitle">Structured to stay editable—update descriptions or dates anytime in <code>data/portfolio_data.php</code>.</p>
        </div>

        <div class="timeline">
            <?php foreach ($portfolio['experience'] as $exp): ?>
                <article class="timeline-item reveal">
                    <span class="timeline-dot" aria-hidden="true"></span>
                    <div class="glass-card">
                        <div class="timeline-top">
                            <div>
                                <h3 class="card-title" style="margin-bottom:4px;"><?= e($exp['company']) ?> — <?= e($exp['role']) ?></h3>
                                <p class="timeline-org"><?= e($exp['type']) ?></p>
                            </div>
                            <span class="chip"><?= e($exp['period']) ?></span>
                        </div>
                        <?php if (!empty($exp['highlights'])): ?>
                            <ul class="timeline-list">
                                <?php foreach ($exp['highlights'] as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if (!empty($exp['editable_note'])): ?>
                            <div class="editable-note"><?= e($exp['editable_note']) ?></div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Skills -->
<section class="section" id="skills">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Skills</span>
            <h2 class="section-title">Technical <span class="gradient-text">Capabilities</span></h2>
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

<!-- Certifications -->
<section class="section" id="certifications">
    <div class="container">
        <div class="section-header reveal">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Credentials</span>
            <h2 class="section-title">Certifications &amp; <span class="gradient-text">Achievements</span></h2>
            <p class="section-subtitle">Each entry supports certificate images and verification links in <code>data/portfolio_data.php</code>.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($portfolio['certifications'] as $cert): ?>
                <article class="glass-card cert-card reveal">
                    <div class="cert-meta">
                        <div class="icon-box" style="margin-bottom:0; width:42px; height:42px;"><?= icon_svg('award', 'icon-sm') ?></div>
                        <span class="chip chip-muted"><?= e($cert['year']) ?></span>
                    </div>
                    <?php if (!empty($cert['image'])): ?>
                        <img src="<?= e($cert['image']) ?>" alt="<?= e($cert['title']) ?>" loading="lazy" style="border-radius:12px; margin-top:8px;">
                    <?php endif; ?>
                    <h3 class="card-title" style="margin-top:10px;"><?= e($cert['title']) ?></h3>
                    <p class="card-text"><?= e($cert['issuer']) ?></p>
                    <div class="cert-footer">
                        <?php if (!empty($cert['verify_url'])): ?>
                            <a href="<?= e($cert['verify_url']) ?>" target="_blank" rel="noopener noreferrer" style="color:var(--electric);">Verify Certificate ↗</a>
                        <?php else: ?>
                            <span>Verification link can be added later</span>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
