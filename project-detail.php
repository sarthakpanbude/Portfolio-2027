<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$slug = (string)($_GET['slug'] ?? '');
$project = get_project_by_slug($slug);

if (!$project) {
    http_response_code(404);
    $pageTitle = 'Project Not Found — Sarthak Milind Panbude';
    $pageDescription = 'The requested project could not be found.';
    require_once __DIR__ . '/includes/header.php';
    ?>
    <section class="page-hero">
        <div class="container">
            <div class="glass-card" style="text-align:center; padding:56px 28px;">
                <span class="eyebrow"><span class="eyebrow-dot"></span>404</span>
                <h1 class="page-title">Project Not Found</h1>
                <p class="section-subtitle" style="margin:0 auto 28px;">This project entry may have been moved or renamed.</p>
                <a href="projects.php" class="btn btn-primary">Back to Projects</a>
            </div>
        </div>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $project['title'] . ' — Project by Sarthak Milind Panbude';
$pageDescription = $project['short_description'];

require_once __DIR__ . '/includes/header.php';

$accent = e($project['accent'] ?? 'blue');
$glyph = ($project['category'] ?? '') === 'Data Analytics' ? 'bar-chart' : (($project['category'] ?? '') === 'AI & Automation' ? 'sparkles' : 'code');
?>

<section class="page-hero">
    <div class="container">
        <a href="projects.php" class="btn btn-sm btn-ghost" style="margin-bottom:24px;">← Back to Projects</a>

        <div class="detail-hero">
            <div>
                <div class="meta-chips" style="margin-top:0; margin-bottom:14px;">
                    <span class="chip"><?= e($project['category'] ?? 'Project') ?></span>
                    <?php if (!empty($project['status'])): ?>
                        <span class="chip chip-purple"><?= e($project['status']) ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="page-title"><?= e($project['title']) ?></h1>
                <p class="section-subtitle"><?= e($project['description']) ?></p>

                <div class="project-tech" style="margin-top:22px;">
                    <?php foreach (($project['technologies'] ?? []) as $tech): ?>
                        <span class="tech-pill"><?= e($tech) ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="hero-cta-row" style="margin-top:26px; margin-bottom:0;">
                    <?php if (!empty($project['github_url'])): ?>
                        <a href="<?= e($project['github_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                            <?= icon_svg('github', 'icon-sm') ?>
                            View on GitHub
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($project['live_url'])): ?>
                        <a href="<?= e($project['live_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-glass">
                            Live Demo
                            <?= icon_svg('arrow-up-right', 'icon-sm') ?>
                        </a>
                    <?php endif; ?>
                    <a href="contact.php" class="btn btn-ghost">Discuss Similar Project</a>
                </div>
            </div>

            <div class="glass-card" style="padding:0;">
                <div class="project-thumb thumb-<?= $accent ?>" style="border-bottom:none; aspect-ratio:16/11;">
                    <?php if (!empty($project['image'])): ?>
                        <img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?>">
                    <?php else: ?>
                        <div class="thumb-art" aria-hidden="true"></div>
                        <div class="thumb-glyph" style="width:74px; height:74px; top:50%; right:50%; transform:translate(50%,-50%);" aria-hidden="true">
                            <?= icon_svg($glyph, 'icon') ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($project['highlights'])): ?>
<section class="section section-compact">
    <div class="container">
        <div class="glass-card reveal">
            <h2 class="card-title">Key Highlights</h2>
            <ul class="timeline-list">
                <?php foreach ($project['highlights'] as $h): ?>
                    <li><?= e($h) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
