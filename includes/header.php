<?php
/**
 * Shared Site Header
 * Expected optional variables:
 *   $pageTitle (string)
 *   $pageDescription (string)
 *   $loadThree (bool)
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$portfolio = get_portfolio_data();
$profile = $portfolio['profile'];
$pageTitle = $pageTitle ?? ($profile['full_name'] . ' — Data Analyst, AI Developer & Web Developer');
$pageDescription = $pageDescription ?? $profile['hero_description'];
$loadThree = $loadThree ?? false;
$currentUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="author" content="<?= e($profile['full_name']) ?>">
    <meta name="theme-color" content="#050816">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($currentUrl) ?>">
    <meta property="og:site_name" content="<?= e($profile['full_name']) ?> Portfolio">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">

    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="<?= $loadThree ? 'has-3d-hero' : '' ?>">
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <div class="ambient-bg" aria-hidden="true">
        <div class="ambient-orb orb-1"></div>
        <div class="ambient-orb orb-2"></div>
        <div class="ambient-orb orb-3"></div>
        <div class="ambient-grid"></div>
    </div>

    <header class="site-header" id="siteHeader">
        <div class="container nav-container">
            <a href="index.php" class="brand" aria-label="<?= e($profile['full_name']) ?> Home">
                <span class="brand-mark">SP</span>
                <span class="brand-text">
                    <strong><?= e($profile['short_name']) ?></strong>
                    <small>Portfolio 2027</small>
                </span>
            </a>

            <nav class="nav-desktop" aria-label="Primary Navigation">
                <a href="index.php" class="<?= is_active_page('index.php') ? 'active' : '' ?>">Home</a>
                <a href="about.php" class="<?= is_active_page('about.php') ? 'active' : '' ?>">About</a>
                <a href="projects.php" class="<?= is_active_page('projects.php') || is_active_page('project-detail.php') ? 'active' : '' ?>">Projects</a>
                <a href="resume.php" class="<?= is_active_page('resume.php') ? 'active' : '' ?>">Resume</a>
                <a href="contact.php" class="<?= is_active_page('contact.php') ? 'active' : '' ?>">Contact</a>
            </nav>

            <div class="nav-actions">
                <a href="contact.php" class="btn btn-sm btn-primary nav-cta">Let's Talk</a>
                <button class="nav-toggle" id="navToggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="mobileDrawer">
                    <span class="icon-open"><?= icon_svg('menu', 'icon') ?></span>
                    <span class="icon-close"><?= icon_svg('close', 'icon') ?></span>
                </button>
            </div>
        </div>
    </header>

    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <nav class="mobile-nav" aria-label="Mobile Navigation">
            <a href="index.php" class="<?= is_active_page('index.php') ? 'active' : '' ?>">Home</a>
            <a href="about.php" class="<?= is_active_page('about.php') ? 'active' : '' ?>">About</a>
            <a href="projects.php" class="<?= is_active_page('projects.php') || is_active_page('project-detail.php') ? 'active' : '' ?>">Projects</a>
            <a href="resume.php" class="<?= is_active_page('resume.php') ? 'active' : '' ?>">Resume</a>
            <a href="contact.php" class="<?= is_active_page('contact.php') ? 'active' : '' ?>">Contact</a>
            <div class="mobile-socials">
                <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><?= icon_svg('linkedin', 'icon') ?></a>
                <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub"><?= icon_svg('github', 'icon') ?></a>
                <a href="mailto:<?= e($profile['email']) ?>" aria-label="Email"><?= icon_svg('mail', 'icon') ?></a>
            </div>
        </nav>
    </div>

    <main id="main-content">
