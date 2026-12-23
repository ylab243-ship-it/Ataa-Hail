<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');
    return $pdo;
}

function db_ready(): bool
{
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $stmt = $pdo->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
        if (!$stmt->fetch()) {
            return false;
        }
        db()->query('SELECT 1 FROM users LIMIT 1');
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

function t(string $key): string
{
    global $translations;
    return $translations[$key] ?? $key;
}

function lang(): string
{
    return $_SESSION['lang'] ?? 'ar';
}

function is_ar(): bool
{
    return lang() === 'ar';
}

function dir_attr(): string
{
    return is_ar() ? 'rtl' : 'ltr';
}

function html_lang(): string
{
    return is_ar() ? 'ar' : 'en';
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function logo_url(): string
{
    return app_url('assets/images/logo.png');
}

function brand_logo(string $class = 'brand-logo'): string
{
    return '<img src="' . e(logo_url()) . '" alt="' . e(t('site_name')) . '" class="' . e($class) . '">';
}

function loc(array $row, string $field): string
{
    $key = $field . '_' . lang();
    if (!empty($row[$key])) {
        return (string) $row[$key];
    }
    return (string) ($row[$field . '_ar'] ?? $row[$field . '_en'] ?? $row[$field] ?? '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(400);
        exit(is_ar() ? 'طلب غير صالح' : 'Invalid request');
    }
}

function flash(?string $type = null, ?string $message = null): ?array
{
    if ($type !== null && $message !== null) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        return null;
    }
    $data = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $data;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $stmt = db()->prepare('SELECT u.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en, a.slug AS association_slug
        FROM users u
        LEFT JOIN associations a ON a.id = u.association_id
        WHERE u.id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch() ?: null;
    return $user;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('error', t('login_required'));
        redirect('login.php');
    }
    if ($user['status'] !== 'active') {
        unset($_SESSION['user_id']);
        flash('error', t('account_inactive'));
        redirect('login.php');
    }
    return $user;
}

function require_role(array $roles): array
{
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        flash('error', t('no_permission'));
        redirect('dashboard/index.php');
    }
    return $user;
}

function can(string $permission): bool
{
    $user = current_user();
    if (!$user) {
        return false;
    }
    if ($user['role'] === 'admin') {
        return true;
    }
    if ($user['role'] !== 'association') {
        return false;
    }
    if (in_array($user['permission'], ['manager', 'all'], true)) {
        return true;
    }
    return $user['permission'] === $permission;
}

function require_assoc_perm(string $permission): array
{
    $user = require_role(['association', 'admin']);
    if ($user['role'] === 'admin') {
        return $user;
    }
    if (!can($permission)) {
        flash('error', t('no_permission'));
        redirect('dashboard/association/index.php');
    }
    return $user;
}

function login_user(array $user): void
{
    $_SESSION['user_id'] = (int) $user['id'];
    session_regenerate_id(true);
}

function logout_user(): void
{
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
}

function dashboard_home(?array $user = null): string
{
    $user = $user ?: current_user();
    if (!$user) {
        return 'login.php';
    }
    return match ($user['role']) {
        'admin' => 'dashboard/admin/index.php',
        'association' => 'dashboard/association/index.php',
        default => 'dashboard/volunteer/index.php',
    };
}

function certificate_code(): string
{
    return strtoupper(bin2hex(random_bytes(5)));
}

function status_label(string $status): string
{
    return t('status_' . $status);
}

function category_label(string $category): string
{
    return t('cat_' . $category);
}

function format_date(?string $date): string
{
    if (!$date) {
        return '-';
    }
    return date('Y/m/d', strtotime($date));
}

function public_stats(): array
{
    $pdo = db();
    return [
        'volunteers' => (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'volunteer' AND status = 'active'")->fetchColumn(),
        'opportunities' => (int) $pdo->query("SELECT COUNT(*) FROM opportunities")->fetchColumn(),
        'associations' => (int) $pdo->query("SELECT COUNT(*) FROM associations WHERE status = 'active'")->fetchColumn(),
        'hours' => (float) $pdo->query("SELECT COALESCE(SUM(hours),0) FROM attendance")->fetchColumn(),
        'certificates' => (int) $pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn(),
    ];
}

function issue_certificate(int $applicationId, int $issuedBy): ?int
{
    $stmt = db()->prepare('SELECT a.*, u.name AS volunteer_name, o.hours_required, o.id AS opportunity_id
        FROM applications a
        JOIN users u ON u.id = a.user_id
        JOIN opportunities o ON o.id = a.opportunity_id
        WHERE a.id = ? LIMIT 1');
    $stmt->execute([$applicationId]);
    $app = $stmt->fetch();
    if (!$app) {
        return null;
    }

    $hoursStmt = db()->prepare('SELECT COALESCE(SUM(hours),0) FROM attendance WHERE application_id = ?');
    $hoursStmt->execute([$applicationId]);
    $hours = (float) $hoursStmt->fetchColumn();
    if ($hours <= 0) {
        $hours = (float) $app['hours_required'];
    }

    $exists = db()->prepare('SELECT id FROM certificates WHERE application_id = ? LIMIT 1');
    $exists->execute([$applicationId]);
    $existing = $exists->fetch();
    if ($existing) {
        db()->prepare("UPDATE applications SET status = 'completed' WHERE id = ?")->execute([$applicationId]);
        return (int) $existing['id'];
    }

    db()->prepare("UPDATE applications SET status = 'completed' WHERE id = ?")->execute([$applicationId]);
    db()->prepare('INSERT INTO certificates (user_id, opportunity_id, application_id, volunteer_name, certificate_code, hours, issued_at, issued_by)
        VALUES (?, ?, ?, ?, ?, ?, CURDATE(), ?)')
        ->execute([
            $app['user_id'],
            $app['opportunity_id'],
            $applicationId,
            $app['volunteer_name'],
            certificate_code(),
            $hours,
            $issuedBy,
        ]);

    return (int) db()->lastInsertId();
}

function render_flash(): void
{
    $flash = flash();
    if (!$flash) {
        return;
    }
    echo '<div class="alert alert-' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
}

function lang_url(string $target): string
{
    $query = $_GET;
    $query['lang'] = $target;
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
    return $uri . '?' . http_build_query($query);
}

function column_exists(string $table, string $column): bool
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $stmt->execute([DB_NAME, $table, $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function ensure_column(string $table, string $column, string $definition): void
{
    if (!column_exists($table, $column)) {
        db()->exec("ALTER TABLE `{$table}` ADD COLUMN `{$column}` {$definition}");
    }
}

function ensure_schema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        db()->exec("CREATE TABLE IF NOT EXISTS favorites (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            opportunity_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_fav (user_id, opportunity_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        ensure_column('associations', 'logo', "VARCHAR(255) NULL");
        ensure_column('associations', 'field_ar', "VARCHAR(150) NULL");
        ensure_column('associations', 'field_en', "VARCHAR(150) NULL");
        ensure_column('associations', 'address_ar', "VARCHAR(255) NULL");
        ensure_column('associations', 'address_en', "VARCHAR(255) NULL");

        ensure_column('opportunities', 'goals_ar', 'TEXT NULL');
        ensure_column('opportunities', 'goals_en', 'TEXT NULL');
        ensure_column('opportunities', 'tasks_ar', 'TEXT NULL');
        ensure_column('opportunities', 'tasks_en', 'TEXT NULL');
        ensure_column('opportunities', 'requirements_ar', 'TEXT NULL');
        ensure_column('opportunities', 'requirements_en', 'TEXT NULL');
        ensure_column('opportunities', 'apply_deadline', 'DATE NULL');
        ensure_column('opportunities', 'start_time', 'TIME NULL');
        ensure_column('opportunities', 'end_time', 'TIME NULL');
        ensure_column('opportunities', 'duration_ar', 'VARCHAR(120) NULL');
        ensure_column('opportunities', 'duration_en', 'VARCHAR(120) NULL');

        db()->exec("UPDATE associations SET
            logo = COALESCE(NULLIF(logo, ''), 'associations/daleel.png'),
            field_ar = COALESCE(NULLIF(field_ar, ''), 'تأهيل للعمل الحر والتدريب الرقمي'),
            field_en = COALESCE(NULLIF(field_en, ''), 'Freelance readiness & digital training'),
            address_ar = COALESCE(NULLIF(address_ar, ''), 'حائل، المملكة العربية السعودية'),
            address_en = COALESCE(NULLIF(address_en, ''), 'Hail, Saudi Arabia')
            WHERE slug = 'daleel'");

        db()->exec("UPDATE associations SET
            field_ar = COALESCE(NULLIF(field_ar, ''), 'العمل الخيري والرعاية المجتمعية'),
            field_en = COALESCE(NULLIF(field_en, ''), 'Charity and community care'),
            address_ar = COALESCE(NULLIF(address_ar, ''), 'حائل، المملكة العربية السعودية'),
            address_en = COALESCE(NULLIF(address_en, ''), 'Hail, Saudi Arabia')
            WHERE slug = 'ensan'");

        // Enrich sample opportunities once if detail fields are empty
        $needSeed = db()->query("SELECT COUNT(*) FROM opportunities WHERE goals_ar IS NULL OR goals_ar = ''")->fetchColumn();
        if ((int) $needSeed > 0) {
            db()->exec("UPDATE opportunities SET
                goals_ar = 'تمكين الشباب من أساسيات العمل الحر وبناء ملف مهني جاهز للسوق.',
                goals_en = 'Empower youth with freelance basics and a market-ready profile.',
                tasks_ar = 'المساعدة في التدريب، دعم المتدربين، وتنظيم الأنشطة العملية داخل القاعة.',
                tasks_en = 'Assist training, support attendees, and organize classroom activities.',
                requirements_ar = 'الالتزام بالمواعيد، مهارات تواصل جيدة، ويفضل معرفة أساسية بالعمل الحر.',
                requirements_en = 'Commitment to schedule, good communication, and preferably basic freelance knowledge.',
                start_time = '16:00:00', end_time = '20:00:00',
                duration_ar = 'أسبوعان (12 ساعة)', duration_en = 'Two weeks (12 hours)',
                apply_deadline = DATE_SUB(start_date, INTERVAL 1 DAY)
                WHERE title_ar = 'دورة أساسيات العمل الحر' AND (goals_ar IS NULL OR goals_ar = '')");
            db()->exec("UPDATE opportunities SET
                goals_ar = 'إنجاح ملتقى المستقلين وتقديم تجربة منظمة للمشاركين.',
                goals_en = 'Deliver a well-organized freelancers meetup experience.',
                tasks_ar = 'استقبال الضيوف، تنظيم التسجيل، والتنسيق مع المتحدثين.',
                tasks_en = 'Guest reception, registration, and speaker coordination.',
                requirements_ar = 'القدرة على العمل ضمن فريق والحضور المبكر يوم الفعالية.',
                requirements_en = 'Teamwork skills and early attendance on the event day.',
                start_time = '09:00:00', end_time = '17:00:00',
                duration_ar = 'يومان', duration_en = 'Two days',
                apply_deadline = DATE_SUB(start_date, INTERVAL 2 DAY)
                WHERE title_ar = 'تنظيم ملتقى المستقلين بحائل' AND (goals_ar IS NULL OR goals_ar = '')");
            db()->exec("UPDATE opportunities SET
                goals_ar = 'دعم المستقلين الجدد لتجاوز بداية مسارهم المهني.',
                goals_en = 'Support new freelancers at the start of their career path.',
                tasks_ar = 'جلسات إرشاد عن بُعد، مراجعة الملفات، والإجابة على الاستفسارات.',
                tasks_en = 'Remote mentoring sessions, profile reviews, and Q&A support.',
                requirements_ar = 'خبرة مناسبة في مجال رقمي، اتصال إنترنت مستقر، والالتزام بالمواعيد.',
                requirements_en = 'Relevant digital experience, stable internet, and schedule commitment.',
                start_time = '18:00:00', end_time = '21:00:00',
                duration_ar = 'شهر مرن', duration_en = 'Flexible month',
                apply_deadline = DATE_ADD(start_date, INTERVAL 20 DAY)
                WHERE title_ar = 'إرشاد رقمي للمستقلين الجدد' AND (goals_ar IS NULL OR goals_ar = '')");
            db()->exec("UPDATE opportunities SET
                goals_ar = 'زيادة الغطاء النباتي وتعزيز الوعي البيئي في أحياء حائل.',
                goals_en = 'Increase green cover and environmental awareness in Hail neighborhoods.',
                tasks_ar = 'زراعة الأشجار، توزيع الشتلات، والمشاركة في التوعية الميدانية.',
                tasks_en = 'Tree planting, seedling distribution, and field awareness.',
                requirements_ar = 'اللياقة المناسبة للعمل الميداني والالتزام بتعليمات السلامة.',
                requirements_en = 'Fitness for field work and adherence to safety instructions.',
                start_time = '07:00:00', end_time = '12:00:00',
                duration_ar = 'يوم واحد', duration_en = 'One day',
                apply_deadline = DATE_SUB(start_date, INTERVAL 2 DAY)
                WHERE title_ar = 'حملة تشجير أحياء حائل' AND (goals_ar IS NULL OR goals_ar = '')");
        }
    } catch (Throwable $e) {
        // Keep the app running if migration cannot complete yet.
    }
}

function association_logo_url(?array $assoc): ?string
{
    $logo = trim((string) ($assoc['logo'] ?? ''));
    if ($logo === '') {
        return null;
    }
    if (preg_match('#^https?://#i', $logo)) {
        return $logo;
    }
    return app_url('assets/images/' . ltrim($logo, '/'));
}

function format_time(?string $time): string
{
    if (!$time) {
        return '-';
    }
    return date('H:i', strtotime($time));
}

function opportunity_duration(array $item): string
{
    $custom = loc($item, 'duration');
    if (trim($custom) !== '' && $custom !== '-') {
        return $custom;
    }
    $hours = (float) ($item['hours_required'] ?? 0);
    if ($hours > 0) {
        return $hours . ' ' . t('hours');
    }
    return '-';
}

function registration_status_label(array $item, int $seats): string
{
    if (($item['status'] ?? '') !== 'open') {
        return t('reg_closed');
    }
    $deadline = $item['apply_deadline'] ?? null;
    if ($deadline && strtotime((string) $deadline) < strtotime(date('Y-m-d'))) {
        return t('reg_deadline_passed');
    }
    if ($seats <= 0) {
        return t('reg_full');
    }
    return t('reg_open');
}

function is_remote_location(?string $location): bool
{
    $loc = trim((string) $location);
    if ($loc === '') {
        return false;
    }
    $hay = function_exists('mb_strtolower') ? mb_strtolower($loc) : strtolower($loc);
    foreach (['عن بُعد', 'عن بعد', 'remote', 'online', 'أونلاين', 'اونلاين'] as $needle) {
        $needleLower = function_exists('mb_strtolower') ? mb_strtolower($needle) : strtolower($needle);
        $found = function_exists('mb_strpos')
            ? mb_strpos($hay, $needleLower) !== false
            : stripos($hay, $needleLower) !== false;
        if ($found) {
            return true;
        }
    }
    return false;
}

function favorite_ids_for_user(?int $userId): array
{
    if (!$userId) {
        return [];
    }
    $stmt = db()->prepare('SELECT opportunity_id FROM favorites WHERE user_id = ?');
    $stmt->execute([$userId]);
    return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
}

function is_favorite(int $userId, int $opportunityId): bool
{
    $stmt = db()->prepare('SELECT 1 FROM favorites WHERE user_id = ? AND opportunity_id = ? LIMIT 1');
    $stmt->execute([$userId, $opportunityId]);
    return (bool) $stmt->fetchColumn();
}

function absolute_url(string $path = ''): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . app_url($path);
}
