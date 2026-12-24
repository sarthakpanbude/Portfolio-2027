<?php
/**
 * Shared Site Footer
 */

declare(strict_types=1);

$portfolio = get_portfolio_data();
$profile = $portfolio['profile'];
$loadThree = $loadThree ?? false;
$currentYear = date('Y');
?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand-col">
                    <a href="index.php" class="brand">
                        <span class="brand-mark">SP</span>
                        <span class="brand-text">
                            <strong><?= e($profile['full_name']) ?></strong>
                            <small>Aspiring Data Analyst • AI Developer</small>
                        </span>
                    </a>
                    <p class="footer-bio">
                        Building data-driven solutions, AI-powered applications, and modern digital experiences from Nashik, Maharashtra.
                    </p>
                    <div class="social-row">
                        <a class="social-pill" href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                            <?= icon_svg('linkedin', 'icon-sm') ?>
                        </a>
                        <a class="social-pill" href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                            <?= icon_svg('github', 'icon-sm') ?>
                        </a>
                        <a class="social-pill" href="mailto:<?= e($profile['email']) ?>" aria-label="Email">
                            <?= icon_svg('mail', 'icon-sm') ?>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="footer-heading">Navigation</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About & Experience</a></li>
                        <li><a href="projects.php">Projects</a></li>
                        <li><a href="resume.php">Resume</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Focus Areas</h3>
                    <ul class="footer-links">
                        <li><a href="projects.php?category=Data+Analytics">Data Analytics & BI</a></li>
                        <li><a href="projects.php?category=AI+%26+Automation">AI & Automation</a></li>
                        <li><a href="projects.php?category=Web+Development">Web Development</a></li>
                        <li><a href="index.php#services">Services</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="footer-heading">Get In Touch</h3>
                    <ul class="footer-contact-list">
                        <li>
                            <?= icon_svg('mail', 'icon-xs') ?>
                            <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
                        </li>
                        <li>
                            <?= icon_svg('phone', 'icon-xs') ?>
                            <a href="tel:<?= e(preg_replace('/\s+/', '', $profile['phone'])) ?>"><?= e($profile['phone']) ?></a>
                        </li>
                        <li>
                            <?= icon_svg('map-pin', 'icon-xs') ?>
                            <span><?= e($profile['location']) ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= e($currentYear) ?> <?= e($profile['full_name']) ?>. Crafted with PHP, Vanilla JS &amp; Three.js.</p>
                <p class="footer-meta"><a href="admin/index.php">Admin Architecture</a></p>
            </div>
        </div>
    </footer>

    <?php if ($loadThree): ?>
        <script src="https://unpkg.com/three@0.160.0/build/three.min.js" defer></script>
        <script src="assets/js/three-scene.js" defer></script>
    <?php endif; ?>
    <script src="assets/js/main.js" defer></script>
</body>
</html>
