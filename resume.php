<?php
declare(strict_types=1);

$pageTitle = 'Resume — Sarthak Milind Panbude';
$pageDescription = 'Printable digital resume of Sarthak Milind Panbude covering education, technical skills, internships, projects, and certifications.';

require_once __DIR__ . '/includes/header.php';
$projects = get_projects();
?>

<section class="page-hero">
    <div class="container">
        <div class="no-print" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:28px;">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span>Digital Resume</span>
                <h1 class="page-title" style="margin-bottom:0;">Curriculum <span class="gradient-text">Vitae</span></h1>
            </div>
            <div style="display:flex; gap:12px; flex-wrap:wrap;">
                <button type="button" class="btn btn-primary" onclick="window.print()">
                    <?= icon_svg('print', 'icon-sm') ?>
                    Print / Save as PDF
                </button>
                <a href="contact.php" class="btn btn-glass">Contact Me</a>
            </div>
        </div>

        <article class="resume-sheet">
            <header class="resume-header">
                <div>
                    <h2 style="font-family:var(--font-display); font-size:2rem; line-height:1.1; margin-bottom:6px;"><?= e($profile['full_name']) ?></h2>
                    <p style="color:var(--electric); font-family:var(--font-mono); font-size:0.86rem; margin-bottom:10px;"><?= e($profile['role_line']) ?></p>
                    <p style="color:var(--text-secondary); font-size:0.9rem;">
                        <?= e($profile['phone']) ?> &nbsp;|&nbsp;
                        <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a> &nbsp;|&nbsp;
                        <?= e($profile['location']) ?>
                    </p>
                </div>
                <img class="resume-avatar" src="<?= e($profile['photo']) ?>" alt="<?= e($profile['full_name']) ?>">
            </header>

            <section class="resume-section">
                <h2>Professional Summary</h2>
                <p class="card-text"><?= e($profile['cv_summary']) ?></p>
            </section>

            <section class="resume-section">
                <h2>Education</h2>
                <?php foreach ($portfolio['education'] as $edu): ?>
                    <div style="margin-bottom:14px;">
                        <div class="timeline-top" style="margin-bottom:2px;">
                            <strong><?= e($edu['degree']) ?> — <?= e($edu['field']) ?> | <?= e($edu['board']) ?></strong>
                            <span style="font-family:var(--font-mono); font-size:0.82rem; color:var(--text-muted);"><?= e($edu['period']) ?></span>
                        </div>
                        <p class="card-text">
                            <?= e($edu['institution']) ?>
                            <?php if (!empty($edu['score'])): ?>
                                • <strong><?= e($edu['score']) ?></strong>
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="resume-section">
                <h2>Technical Skills</h2>
                <div class="grid-2" style="gap:14px;">
                    <?php foreach ($portfolio['skills'] as $groupName => $group): ?>
                        <div>
                            <strong style="display:block; margin-bottom:6px;"><?= e($groupName) ?></strong>
                            <div class="skill-tags" style="margin-top:0;">
                                <?php foreach ($group['items'] as $skill): ?>
                                    <span class="skill-tag" style="padding:4px 10px; font-size:0.8rem;"><?= e($skill) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="resume-section">
                <h2>Experience</h2>
                <?php foreach ($portfolio['experience'] as $exp): ?>
                    <div style="margin-bottom:16px;">
                        <div class="timeline-top" style="margin-bottom:4px;">
                            <strong><?= e($exp['role']) ?> | <?= e($exp['company']) ?></strong>
                            <span style="font-family:var(--font-mono); font-size:0.82rem; color:var(--text-muted);"><?= e($exp['period']) ?></span>
                        </div>
                        <?php if (!empty($exp['highlights'])): ?>
                            <ul class="timeline-list" style="margin-top:6px;">
                                <?php foreach ($exp['highlights'] as $h): ?>
                                    <li><?= e($h) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="resume-section">
                <h2>Key Projects</h2>
                <?php foreach ($projects as $project): ?>
                    <div style="margin-bottom:12px;">
                        <strong><?= e($project['title']) ?></strong>
                        <span style="color:var(--text-muted); font-size:0.84rem;"> | <?= e(implode(', ', $project['technologies'] ?? [])) ?></span>
                        <p class="card-text" style="font-size:0.9rem;"><?= e($project['short_description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="resume-section" style="margin-bottom:0;">
                <h2>Certifications &amp; Languages</h2>
                <ul class="timeline-list" style="margin-top:0; margin-bottom:14px;">
                    <?php foreach ($portfolio['certifications'] as $cert): ?>
                        <li><?= e($cert['title']) ?> — <?= e($cert['issuer']) ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="card-text">
                    <strong>Languages:</strong>
                    <?php
                        $langParts = array_map(
                            static fn(array $l): string => $l['name'] . ' (' . $l['level'] . ')',
                            $profile['languages']
                        );
                        echo e(implode(' • ', $langParts));
                    ?>
                </p>
            </section>
        </article>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
