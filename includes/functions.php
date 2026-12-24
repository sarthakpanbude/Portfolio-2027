<?php
/**
 * Shared Portfolio Helper Functions
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';

/**
 * Safely escape HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Load structured portfolio data separated from UI templates.
 */
function get_portfolio_data(): array
{
    static $data = null;
    if ($data === null) {
        $data = require __DIR__ . '/../data/portfolio_data.php';
    }
    return $data;
}

/**
 * Load projects from MySQL (when enabled & reachable) or JSON fallback.
 */
function get_projects(?string $category = null): array
{
    $projects = [];
    $pdo = get_db_connection();

    if ($pdo instanceof PDO) {
        try {
            if ($category && $category !== 'All') {
                $stmt = $pdo->prepare(
                    'SELECT * FROM projects WHERE category = :category ORDER BY sort_order ASC, id ASC'
                );
                $stmt->execute([':category' => $category]);
            } else {
                $stmt = $pdo->query('SELECT * FROM projects ORDER BY sort_order ASC, id ASC');
            }
            $rows = $stmt->fetchAll();
            foreach ($rows as $row) {
                $row['highlights'] = json_decode((string)($row['highlights_json'] ?? '[]'), true) ?: [];
                $row['technologies'] = json_decode((string)($row['technologies_json'] ?? '[]'), true) ?: [];
                $row['featured'] = (bool)($row['featured'] ?? true);
                $projects[] = $row;
            }
            return $projects;
        } catch (Throwable $e) {
            error_log('Project query failed, falling back to JSON: ' . $e->getMessage());
        }
    }

    $jsonPath = __DIR__ . '/../data/projects.json';
    if (is_file($jsonPath)) {
        $decoded = json_decode((string)file_get_contents($jsonPath), true);
        if (is_array($decoded)) {
            $projects = $decoded;
        }
    }

    if ($category && $category !== 'All') {
        $projects = array_values(array_filter(
            $projects,
            static fn(array $p): bool => ($p['category'] ?? '') === $category
        ));
    }

    return $projects;
}

/**
 * Find a single project by slug.
 */
function get_project_by_slug(string $slug): ?array
{
    $slug = trim($slug);
    if ($slug === '') {
        return null;
    }

    foreach (get_projects() as $project) {
        if (($project['slug'] ?? '') === $slug) {
            return $project;
        }
    }

    return null;
}

/**
 * Return standard project categories.
 */
function get_project_categories(): array
{
    return ['All', 'Data Analytics', 'AI & Automation', 'Web Development'];
}

/**
 * Compute base URL dynamically for XAMPP subfolder compatibility.
 */
function get_base_url(): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '\\') {
        return '';
    }
    return rtrim($scriptDir, '/');
}

/**
 * Check if current page matches nav item.
 */
function is_active_page(string $page): bool
{
    $current = basename($_SERVER['PHP_SELF'] ?? 'index.php');
    return strtolower($current) === strtolower($page);
}

/**
 * Generate or retrieve CSRF token for form protection.
 */
function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token safely.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Process and persist contact form submissions securely.
 * Saves to MySQL when enabled, or storage/messages.jsonl by default.
 */
function process_contact_submission(array $post): array
{
    $result = [
        'submitted' => true,
        'success' => false,
        'errors' => [],
        'message' => '',
        'old' => [
            'name' => trim((string)($post['name'] ?? '')),
            'email' => trim((string)($post['email'] ?? '')),
            'subject' => trim((string)($post['subject'] ?? '')),
            'message' => trim((string)($post['message'] ?? '')),
        ],
    ];

    // 1. CSRF Verification
    if (!verify_csrf_token((string)($post['csrf_token'] ?? ''))) {
        $result['errors']['form'] = 'Security session expired. Please refresh the page and try again.';
        return $result;
    }

    // 2. Honeypot Spam Protection
    if (trim((string)($post['website'] ?? '')) !== '') {
        $result['errors']['form'] = 'Spam check failed. Submission was not accepted.';
        return $result;
    }

    // 3. Basic Session Rate Limit (15 seconds between submissions)
    $lastSent = (int)($_SESSION['last_contact_time'] ?? 0);
    if (time() - $lastSent < 15) {
        $wait = 15 - (time() - $lastSent);
        $result['errors']['form'] = "Please wait {$wait} seconds before sending another message.";
        return $result;
    }

    // 4. Input Validation
    $name = $result['old']['name'];
    $email = $result['old']['email'];
    $subject = $result['old']['subject'];
    $message = $result['old']['message'];

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $result['errors']['name'] = 'Please enter your name (2–100 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
        $result['errors']['email'] = 'Please enter a valid email address.';
    }
    if (mb_strlen($subject) < 3 || mb_strlen($subject) > 150) {
        $result['errors']['subject'] = 'Please enter a short subject (3–150 characters).';
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 3000) {
        $result['errors']['message'] = 'Please write a message between 10 and 3000 characters.';
    }

    if (!empty($result['errors'])) {
        return $result;
    }

    $record = [
        'id' => bin2hex(random_bytes(8)),
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'ip_hash' => hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown')),
        'created_at' => gmdate('c'),
    ];

    $saved = false;
    $pdo = get_db_connection();

    if ($pdo instanceof PDO) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO contact_messages (name, email, subject, message, ip_hash)
                 VALUES (:name, :email, :subject, :message, :ip_hash)'
            );
            $stmt->execute([
                ':name' => $record['name'],
                ':email' => $record['email'],
                ':subject' => $record['subject'],
                ':message' => $record['message'],
                ':ip_hash' => $record['ip_hash'],
            ]);
            $saved = true;
        } catch (Throwable $e) {
            error_log('Contact DB insert failed: ' . $e->getMessage());
        }
    }

    if (!$saved) {
        $storageDir = __DIR__ . '/../storage';
        if (!is_dir($storageDir)) {
            @mkdir($storageDir, 0750, true);
        }
        $file = $storageDir . '/messages.jsonl';
        $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        $saved = file_put_contents($file, $line, FILE_APPEND | LOCK_EX) !== false;
    }

    if (!$saved) {
        $result['errors']['form'] = 'Unable to save your message on the server right now. Please email directly instead.';
        return $result;
    }

    $_SESSION['last_contact_time'] = time();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $result['success'] = true;
    $result['old'] = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
    $result['message'] = 'Your message has been securely saved to the portfolio inbox. For immediate response, you can also reach out directly via email or LinkedIn.';

    return $result;
}

/**
 * Clean inline SVG icon library (no external font dependency).
 */
function icon_svg(string $name, string $class = 'icon'): string
{
    $c = e($class);
    $icons = [
        'linkedin' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>',
        'github' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2A10 10 0 0 0 2 12C2 16.42 4.87 20.17 8.84 21.5C9.34 21.58 9.5 21.27 9.5 21C9.5 20.77 9.5 20.14 9.5 19.31C6.73 19.91 6.14 17.97 6.14 17.97C5.68 16.81 5.03 16.5 5.03 16.5C4.12 15.88 5.1 15.9 5.1 15.9C6.1 15.97 6.63 16.93 6.63 16.93C7.5 18.45 8.97 18 9.54 17.76C9.63 17.11 9.89 16.67 10.17 16.42C7.95 16.17 5.62 15.31 5.62 11.5C5.62 10.39 6 9.5 6.65 8.79C6.55 8.54 6.2 7.5 6.75 6.15C6.75 6.15 7.59 5.88 9.5 7.17C10.29 6.95 11.15 6.84 12 6.84C12.85 6.84 13.71 6.95 14.5 7.17C16.41 5.88 17.25 6.15 17.25 6.15C17.8 7.5 17.45 8.54 17.35 8.79C18 9.5 18.38 10.39 18.38 11.5C18.38 15.32 16.04 16.16 13.81 16.41C14.17 16.72 14.5 17.33 14.5 18.26C14.5 19.6 14.5 20.68 14.5 21C14.5 21.27 14.66 21.59 15.17 21.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z"/></svg>',
        'mail' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>',
        'phone' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>',
        'map-pin' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'arrow-right' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
        'arrow-up-right' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>',
        'download' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>',
        'chart' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 16v-5"/><path d="M12 16V8"/><path d="M17 16v-9"/></svg>',
        'bar-chart' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="20" x2="12" y2="10"/><line x1="18" y1="20" x2="18" y2="4"/><line x1="6" y1="20" x2="6" y2="16"/></svg>',
        'pie-chart' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>',
        'sparkles' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/></svg>',
        'code' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
        'terminal' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="4 17 10 11 4 5"/><line x1="12" y1="19" x2="20" y2="19"/></svg>',
        'database' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>',
        'cpu' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M15 2v2M15 20v2M2 15h2M2 9h2M20 15h2M20 9h2M9 2v2M9 20v2"/></svg>',
        'layers' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
        'globe' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        'message' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
        'workflow' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="15" y="15" width="6" height="6" rx="1"/><path d="M6 9v3a3 3 0 0 0 3 3h6"/></svg>',
        'zap' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        'briefcase' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
        'layout' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>',
        'award' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
        'graduation' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
        'check' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>',
        'menu' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>',
        'close' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
        'print' => '<svg class="' . $c . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>',
    ];

    return $icons[$name] ?? $icons['sparkles'];
}
