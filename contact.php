<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$formState = [
    'submitted' => false,
    'success' => false,
    'errors' => [],
    'message' => '',
    'old' => ['name' => '', 'email' => '', 'subject' => '', 'message' => ''],
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $formState = process_contact_submission($_POST);
}

$pageTitle = 'Contact — Sarthak Milind Panbude';
$pageDescription = 'Get in touch with Sarthak Milind Panbude for Data Analytics, AI Development, Web Development, internships, or freelance collaborations.';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="eyebrow"><span class="eyebrow-dot"></span>Contact</span>
        <h1 class="page-title">Let's Build Something <span class="gradient-text">Intelligent</span></h1>
        <p class="section-subtitle" style="max-width:660px;">Reach out for internships, data analytics projects, AI-powered websites, or freelance collaboration opportunities.</p>
    </div>
</section>

<section class="section section-compact">
    <div class="container">
        <div class="contact-grid">
            <div class="reveal">
                <div class="contact-item">
                    <div class="icon-box"><?= icon_svg('mail', 'icon-sm') ?></div>
                    <div>
                        <small>Email</small>
                        <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-box"><?= icon_svg('phone', 'icon-sm') ?></div>
                    <div>
                        <small>Phone</small>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', $profile['phone'])) ?>"><?= e($profile['phone']) ?></a>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-box"><?= icon_svg('linkedin', 'icon-sm') ?></div>
                    <div>
                        <small>LinkedIn</small>
                        <a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener noreferrer">linkedin.com/in/sarthak-panbude-607191330</a>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-box"><?= icon_svg('github', 'icon-sm') ?></div>
                    <div>
                        <small>GitHub</small>
                        <a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener noreferrer">github.com/sarthakpanbude</a>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="icon-box"><?= icon_svg('map-pin', 'icon-sm') ?></div>
                    <div>
                        <small>Location</small>
                        <span><?= e($profile['location']) ?></span>
                    </div>
                </div>
            </div>

            <div class="glass-card reveal">
                <h2 class="card-title" style="margin-bottom:6px;">Send a Message</h2>
                <p class="card-text" style="margin-bottom:22px;">Validated securely with PHP, CSRF protection, honeypot spam filter, and server-side storage.</p>

                <?php if ($formState['submitted'] && $formState['success']): ?>
                    <div class="alert alert-success" role="status">
                        <strong>Message Saved!</strong> <?= e($formState['message']) ?>
                    </div>
                <?php elseif (!empty($formState['errors']['form'])): ?>
                    <div class="alert alert-error" role="alert">
                        <?= e($formState['errors']['form']) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="contact.php" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= e(get_csrf_token()) ?>">

                    <!-- Honeypot anti-spam field -->
                    <div class="hp-field" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="name">Your Name</label>
                            <input class="form-control" type="text" id="name" name="name" value="<?= e($formState['old']['name']) ?>" placeholder="Enter your name" required maxlength="100">
                            <?php if (!empty($formState['errors']['name'])): ?>
                                <span class="field-error"><?= e($formState['errors']['name']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <input class="form-control" type="email" id="email" name="email" value="<?= e($formState['old']['email']) ?>" placeholder="you@example.com" required maxlength="160">
                            <?php if (!empty($formState['errors']['email'])): ?>
                                <span class="field-error"><?= e($formState['errors']['email']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="subject">Subject</label>
                            <input class="form-control" type="text" id="subject" name="subject" value="<?= e($formState['old']['subject']) ?>" placeholder="Project inquiry, internship, or collaboration" required maxlength="150">
                            <?php if (!empty($formState['errors']['subject'])): ?>
                                <span class="field-error"><?= e($formState['errors']['subject']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="message">Message</label>
                            <textarea class="form-control" id="message" name="message" placeholder="Tell me about your idea, timeline, or role..." required maxlength="3000"><?= e($formState['old']['message']) ?></textarea>
                            <?php if (!empty($formState['errors']['message'])): ?>
                                <span class="field-error"><?= e($formState['errors']['message']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        Send Message
                        <?= icon_svg('arrow-right', 'icon-sm') ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
