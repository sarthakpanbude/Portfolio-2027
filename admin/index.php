<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$projects = get_projects();
$portfolio = get_portfolio_data();
$dbConnected = get_db_connection() instanceof PDO;
$messagesFile = __DIR__ . '/../storage/messages.jsonl';
$messageCount = 0;

if (is_file($messagesFile)) {
    $lines = file($messagesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $messageCount = is_array($lines) ? count($lines) : 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Architecture — Portfolio 2027</title>
    <link rel="icon" type="image/svg+xml" href="../assets/images/favicon.svg">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="ambient-bg" aria-hidden="true">
        <div class="ambient-orb orb-1"></div>
        <div class="ambient-orb orb-2"></div>
        <div class="ambient-grid"></div>
    </div>

    <main class="container" style="padding:72px 0;">
        <a href="../index.php" class="btn btn-sm btn-ghost" style="margin-bottom:24px;">← Back to Portfolio</a>

        <div class="glass-card">
            <span class="eyebrow"><span class="eyebrow-dot"></span>Future Admin Panel</span>
            <h1 class="section-title">Dynamic Management <span class="gradient-text">Architecture</span></h1>
            <p class="section-subtitle" style="margin-bottom:28px;">
                This folder is prepared for your future PHP + MySQL admin dashboard (secure login, add/edit/delete projects, upload images, manage certifications, experience, and skills).
            </p>

            <div class="grid-3" style="margin-bottom:28px;">
                <div class="glass-card" style="padding:20px;">
                    <small style="color:var(--text-muted); font-family:var(--font-mono);">DATA SOURCE</small>
                    <h2 class="card-title" style="margin-top:6px;"><?= $dbConnected ? 'MySQL Connected' : 'JSON File Mode' ?></h2>
                    <p class="card-text" style="font-size:0.88rem;">Switch via <code>USE_DATABASE</code> in <code>config/database.php</code>.</p>
                </div>
                <div class="glass-card" style="padding:20px;">
                    <small style="color:var(--text-muted); font-family:var(--font-mono);">PROJECTS LOADED</small>
                    <h2 class="card-title" style="margin-top:6px;"><?= count($projects) ?> Projects</h2>
                    <p class="card-text" style="font-size:0.88rem;">Decoupled in <code>data/projects.json</code> or <code>projects</code> table.</p>
                </div>
                <div class="glass-card" style="padding:20px;">
                    <small style="color:var(--text-muted); font-family:var(--font-mono);">LOCAL INBOX</small>
                    <h2 class="card-title" style="margin-top:6px;"><?= $messageCount ?> Messages</h2>
                    <p class="card-text" style="font-size:0.88rem;">Protected in <code>storage/messages.jsonl</code>.</p>
                </div>
            </div>

            <div class="editable-note">
                <strong>Next Step When Ready:</strong> Import <code>sql/schema.sql</code> in phpMyAdmin, set <code>USE_DATABASE</code> to <code>true</code> inside <code>config/database.php</code>, and add authenticated CRUD views inside <code>admin/</code> using PHP <code>password_hash()</code> / <code>password_verify()</code>.
            </div>
        </div>
    </main>
</body>
</html>
