<?php
declare(strict_types=1);

$pageTitle = 'Projects — Sarthak Milind Panbude';
$pageDescription = 'Explore data analytics dashboards, web development applications, and upcoming AI & automation projects by Sarthak Milind Panbude.';

require_once __DIR__ . '/includes/header.php';

$projects = get_projects();
$categories = get_project_categories();
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>Project Gallery</span>
        <h1 class="page-title">Selected <span class="gradient-text">Work &amp; Builds</span></h1>
        <p class="section-subtitle" style="max-width:680px;">Filter across Data Analytics, AI &amp; Automation, and Web Development. All project data is decoupled from the UI in <code>data/projects.json</code> (and ready for MySQL via <code>config/database.php</code>).</p>
    </div>
</section>

<section class="section section-compact">
    <div class="container">
        <div class="filter-bar reveal" role="group" aria-label="Filter projects by category">
            <?php foreach ($categories as $idx => $cat): ?>
                <button type="button" class="filter-btn <?= $idx === 0 ? 'active' : '' ?>" data-filter="<?= e($cat) ?>" aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>">
                    <?= e($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="grid-3">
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
                        <div class="timeline-top" style="margin-bottom:8px;">
                            <h2 class="card-title" style="margin-bottom:0;"><?= e($project['title']) ?></h2>
                        </div>
                        <p class="card-text"><?= e($project['short_description']) ?></p>
                        <div class="project-tech">
                            <?php foreach (($project['technologies'] ?? []) as $tech): ?>
                                <span class="tech-pill"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="project-actions">
                            <a href="project-detail.php?slug=<?= urlencode((string)$project['slug']) ?>" class="btn btn-sm btn-primary">
                                Case Details
                                <?= icon_svg('arrow-up-right', 'icon-xs') ?>
                            </a>
                            <?php if (!empty($project['github_url'])): ?>
                                <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-glass">
                                    <?= icon_svg('github', 'icon-xs') ?>
                                    Code
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($project['live_url'])): ?>
                                <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-ghost">
                                    Live
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div id="projectsEmpty" class="glass-card" hidden style="text-align:center; padding:48px 24px;">
            <h2 class="card-title">Upcoming AI &amp; Automation Showcase</h2>
            <p class="card-text">No entries have been published in this category yet. Add a project to <code>data/projects.json</code> or via the future Admin Panel and it will appear automatically here.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
