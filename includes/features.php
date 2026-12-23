<?php
declare(strict_types=1);

function ensure_advanced_schema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        ensure_column('opportunities', 'skills', 'VARCHAR(255) NULL');
        ensure_column('opportunities', 'lat', 'DECIMAL(10,7) NULL');
        ensure_column('opportunities', 'lng', 'DECIMAL(10,7) NULL');
        ensure_column('opportunities', 'qr_token', 'VARCHAR(64) NULL');

        db()->exec("CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            title_ar VARCHAR(255) NOT NULL,
            title_en VARCHAR(255) NOT NULL,
            body_ar TEXT,
            body_en TEXT,
            link VARCHAR(255) NULL,
            type VARCHAR(40) DEFAULT 'info',
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        db()->exec("CREATE TABLE IF NOT EXISTS feedback (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            opportunity_id INT NULL,
            rating TINYINT NULL,
            type ENUM('review','suggestion','complaint') DEFAULT 'review',
            message TEXT NOT NULL,
            status ENUM('new','reviewed') DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (opportunity_id) REFERENCES opportunities(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed skills / coords / QR for existing opportunities
        $rows = db()->query('SELECT id, title_ar, location, qr_token, skills, lat FROM opportunities')->fetchAll();
        foreach ($rows as $row) {
            $updates = [];
            $params = [];
            if (empty($row['qr_token'])) {
                $updates[] = 'qr_token = ?';
                $params[] = bin2hex(random_bytes(16));
            }
            if (empty($row['skills'])) {
                $skillsMap = [
                    'دورة أساسيات العمل الحر' => 'تواصل,تدريب,عمل حر',
                    'تنظيم ملتقى المستقلين بحائل' => 'تنظيم فعاليات,استقبال,تصوير',
                    'إرشاد رقمي للمستقلين الجدد' => 'إرشاد,رقمي,كتابة',
                    'حملة تشجير أحياء حائل' => 'بيئة,عمل ميداني,توعية',
                ];
                $updates[] = 'skills = ?';
                $params[] = $skillsMap[$row['title_ar']] ?? 'تطوع,عمل جماعي';
            }
            if ($row['lat'] === null) {
                $coords = hail_location_coords((string) $row['location']);
                $updates[] = 'lat = ?';
                $updates[] = 'lng = ?';
                $params[] = $coords['lat'];
                $params[] = $coords['lng'];
            }
            if ($updates) {
                $params[] = (int) $row['id'];
                db()->prepare('UPDATE opportunities SET ' . implode(', ', $updates) . ' WHERE id = ?')->execute($params);
            }
        }

        refresh_reminder_notifications();
    } catch (Throwable $e) {
        // keep running
    }
}

function hail_location_coords(string $location): array
{
    $loc = function_exists('mb_strtolower') ? mb_strtolower($location) : strtolower($location);
    if (str_contains($loc, 'عن ب') || str_contains($loc, 'remote') || str_contains($loc, 'online') || str_contains($loc, 'اونلاين') || str_contains($loc, 'أونلاين')) {
        return ['lat' => 27.5114, 'lng' => 41.7208];
    }
    if (str_contains($loc, 'قاعة') || str_contains($loc, 'ملتقى')) {
        return ['lat' => 27.5235, 'lng' => 41.6950];
    }
    if (str_contains($loc, 'دليل') || str_contains($loc, 'مقر')) {
        return ['lat' => 27.5180, 'lng' => 41.7055];
    }
    if (str_contains($loc, 'أحياء') || str_contains($loc, 'تشجير')) {
        return ['lat' => 27.5402, 'lng' => 41.6820];
    }
    return ['lat' => 27.5114, 'lng' => 41.7208];
}

function notify_user(int $userId, string $titleAr, string $titleEn, string $bodyAr, string $bodyEn, ?string $link = null, string $type = 'info'): void
{
    db()->prepare('INSERT INTO notifications (user_id, title_ar, title_en, body_ar, body_en, link, type) VALUES (?,?,?,?,?,?,?)')
        ->execute([$userId, $titleAr, $titleEn, $bodyAr, $bodyEn, $link, $type]);
}

function notify_volunteers_new_opportunity(array $opp): void
{
    $vols = db()->query("SELECT id FROM users WHERE role = 'volunteer' AND status = 'active'")->fetchAll(PDO::FETCH_COLUMN);
    $link = 'opportunity.php?id=' . (int) $opp['id'];
    foreach ($vols as $uid) {
        notify_user(
            (int) $uid,
            'فرصة تطوعية جديدة',
            'New volunteer opportunity',
            'تم نشر فرصة: ' . ($opp['title_ar'] ?? ''),
            'A new opportunity was published: ' . ($opp['title_en'] ?? ''),
            $link,
            'opportunity'
        );
    }
}

function refresh_reminder_notifications(): void
{
    // Upcoming accepted opportunities within 2 days
    $stmt = db()->query("SELECT a.user_id, o.id, o.title_ar, o.title_en, o.start_date
        FROM applications a
        JOIN opportunities o ON o.id = a.opportunity_id
        WHERE a.status = 'accepted'
          AND o.start_date IS NOT NULL
          AND o.start_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 2 DAY)");
    foreach ($stmt->fetchAll() as $row) {
        $exists = db()->prepare("SELECT id FROM notifications
            WHERE user_id = ? AND type = 'reminder' AND link = ? AND DATE(created_at) = CURDATE() LIMIT 1");
        $link = 'opportunity.php?id=' . (int) $row['id'];
        $exists->execute([(int) $row['user_id'], $link]);
        if ($exists->fetch()) {
            continue;
        }
        notify_user(
            (int) $row['user_id'],
            'تذكير بموعد التطوع',
            'Volunteer reminder',
            'موعد فرصتك قريب: ' . $row['title_ar'] . ' في ' . $row['start_date'],
            'Your opportunity is soon: ' . $row['title_en'] . ' on ' . $row['start_date'],
            $link,
            'reminder'
        );
    }

    // Favorite opportunities starting soon
    $fav = db()->query("SELECT f.user_id, o.id, o.title_ar, o.title_en, o.start_date
        FROM favorites f
        JOIN opportunities o ON o.id = f.opportunity_id
        WHERE o.start_date IS NOT NULL
          AND o.start_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 2 DAY)");
    foreach ($fav->fetchAll() as $row) {
        $link = 'opportunity.php?id=' . (int) $row['id'];
        $exists = db()->prepare("SELECT id FROM notifications
            WHERE user_id = ? AND type = 'favorite' AND link = ? AND DATE(created_at) = CURDATE() LIMIT 1");
        $exists->execute([(int) $row['user_id'], $link]);
        if ($exists->fetch()) {
            continue;
        }
        notify_user(
            (int) $row['user_id'],
            'تنبيه للمفضلة',
            'Favorite alert',
            'فرصة في مفضلتك تقترب: ' . $row['title_ar'],
            'A favorited opportunity is approaching: ' . $row['title_en'],
            $link,
            'favorite'
        );
    }
}

function unread_notifications_count(int $userId): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}

function user_notifications(int $userId, int $limit = 20): array
{
    $stmt = db()->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT ' . (int) $limit);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function volunteer_stats(int $userId): array
{
    $apps = db()->prepare('SELECT COUNT(*) FROM applications WHERE user_id = ?');
    $apps->execute([$userId]);
    $accepted = db()->prepare("SELECT COUNT(*) FROM applications WHERE user_id = ? AND status IN ('accepted','completed')");
    $accepted->execute([$userId]);
    $completed = db()->prepare("SELECT COUNT(*) FROM applications WHERE user_id = ? AND status = 'completed'");
    $completed->execute([$userId]);
    $hours = db()->prepare('SELECT COALESCE(SUM(hours),0) FROM attendance WHERE user_id = ?');
    $hours->execute([$userId]);
    $certs = db()->prepare('SELECT COUNT(*) FROM certificates WHERE user_id = ?');
    $certs->execute([$userId]);
    return [
        'applications' => (int) $apps->fetchColumn(),
        'accepted' => (int) $accepted->fetchColumn(),
        'completed' => (int) $completed->fetchColumn(),
        'hours' => (float) $hours->fetchColumn(),
        'certificates' => (int) $certs->fetchColumn(),
    ];
}

function volunteer_badges(int $userId): array
{
    $s = volunteer_stats($userId);
    $badges = [];
    $catalog = [
        ['code' => 'starter', 'min_hours' => 0, 'min_apps' => 1, 'icon' => 'fa-seedling', 'ar' => 'مبتدئ العطاء', 'en' => 'Giving Starter'],
        ['code' => 'active', 'min_hours' => 10, 'min_apps' => 2, 'icon' => 'fa-bolt', 'ar' => 'متطوع نشيط', 'en' => 'Active Volunteer'],
        ['code' => 'distinguished', 'min_hours' => 30, 'min_apps' => 3, 'icon' => 'fa-star', 'ar' => 'متميز', 'en' => 'Distinguished'],
        ['code' => 'ambassador', 'min_hours' => 50, 'min_apps' => 5, 'icon' => 'fa-trophy', 'ar' => 'سفير العطاء', 'en' => 'Ataa Ambassador'],
        ['code' => 'certified', 'min_hours' => 0, 'min_certs' => 1, 'icon' => 'fa-certificate', 'ar' => 'حامل شهادة', 'en' => 'Certified'],
    ];
    foreach ($catalog as $b) {
        $ok = true;
        if (isset($b['min_apps']) && $s['accepted'] < $b['min_apps'] && $s['applications'] < $b['min_apps']) {
            // starter needs at least 1 application
            if ($b['code'] === 'starter' && $s['applications'] < 1) {
                $ok = false;
            } elseif ($b['code'] !== 'starter' && $s['accepted'] < ($b['min_apps'] ?? 0)) {
                $ok = false;
            }
        }
        if (isset($b['min_hours']) && $b['min_hours'] > 0 && $s['hours'] < $b['min_hours']) {
            $ok = false;
        }
        if (isset($b['min_certs']) && $s['certificates'] < $b['min_certs']) {
            $ok = false;
        }
        if ($b['code'] === 'starter') {
            $ok = $s['applications'] >= 1;
        }
        if ($ok) {
            $badges[] = $b;
        }
    }
    return $badges;
}

function volunteer_level(int $userId): array
{
    $hours = volunteer_stats($userId)['hours'];
    if ($hours >= 50) {
        return ['ar' => 'سفير العطاء', 'en' => 'Ataa Ambassador', 'code' => 'ambassador'];
    }
    if ($hours >= 30) {
        return ['ar' => 'متميز', 'en' => 'Distinguished', 'code' => 'distinguished'];
    }
    if ($hours >= 10) {
        return ['ar' => 'نشيط', 'en' => 'Active', 'code' => 'active'];
    }
    return ['ar' => 'مبتدئ', 'en' => 'Beginner', 'code' => 'starter'];
}

function ai_assistant_reply(string $message): array
{
    $q = mb_strtolower(trim($message));
    $links = [];
    $answerAr = '';
    $answerEn = '';

    if ($q === '' ) {
        return [
            'ar' => 'مرحباً! اسألني عن الفرص، الشهادات، المفضلة، أو كيف تبدأ التطوع في حائل.',
            'en' => 'Hi! Ask me about opportunities, certificates, favorites, or how to start volunteering in Hail.',
            'links' => [],
        ];
    }

    if (preg_match('/شهادة|شهادات|certificate/u', $q)) {
        $answerAr = 'الشهادات تصدر بعد اعتماد ساعاتك من الجمعية. يمكنك التحقق من أي شهادة من صفحة التحقق، وعرض شهاداتك من لوحة المتطوع.';
        $answerEn = 'Certificates are issued after your hours are approved. Verify any certificate on the verify page, and view yours in the volunteer dashboard.';
        $links = [
            ['label_ar' => 'التحقق من شهادة', 'label_en' => 'Verify certificate', 'url' => app_url('verify.php')],
            ['label_ar' => 'شهاداتي', 'label_en' => 'My certificates', 'url' => app_url('dashboard/volunteer/certificates.php')],
        ];
    } elseif (preg_match('/مفضل|favorite|♥|❤️/u', $q)) {
        $answerAr = 'احفظ أي فرصة بالضغط على أيقونة القلب، ثم ارجع لها لاحقاً من صفحة المفضلة. سننبهك أيضاً قبل موعد الفرص المحفوظة.';
        $answerEn = 'Save any opportunity with the heart icon, then revisit it from Favorites. We also remind you before favorited opportunities start.';
        $links = [['label_ar' => 'المفضلة', 'label_en' => 'Favorites', 'url' => app_url('dashboard/volunteer/favorites.php')]];
    } elseif (preg_match('/عن بعد|اونلاين|أونلاين|remote|online/u', $q)) {
        $answerAr = 'يمكنك تصفية الفرص عن بُعد من صفحة الفرص. إليك أحدث الفرص المناسبة:';
        $answerEn = 'Filter remote opportunities on the opportunities page. Here are matching ones:';
        $stmt = db()->query("SELECT id, title_ar, title_en, location FROM opportunities WHERE status='open' AND (location LIKE '%عن ب%' OR location LIKE '%remote%' OR location LIKE '%online%') ORDER BY start_date ASC LIMIT 5");
        foreach ($stmt->fetchAll() as $row) {
            $links[] = ['label_ar' => $row['title_ar'], 'label_en' => $row['title_en'], 'url' => app_url('opportunity.php?id=' . $row['id'])];
        }
        $links[] = ['label_ar' => 'كل الفرص عن بُعد', 'label_en' => 'All remote opportunities', 'url' => app_url('opportunities.php?mode=remote')];
    } elseif (preg_match('/خريط|map|موقع|وصل/u', $q)) {
        $answerAr = 'الخريطة التفاعلية تعرض مواقع الفرص في حائل مع إمكانية فتح الاتجاهات.';
        $answerEn = 'The interactive map shows opportunity locations in Hail with directions.';
        $links = [['label_ar' => 'فتح الخريطة', 'label_en' => 'Open map', 'url' => app_url('map.php')]];
    } elseif (preg_match('/كيف|ابدأ|تسجيل|register|start|join/u', $q)) {
        $answerAr = 'ابدأ بإنشاء حساب متطوع، ثم تصفح الفرص وقدم على ما يناسبك. بعد القبول والمشاركة ستُوثق ساعاتك وتصدر شهادتك.';
        $answerEn = 'Create a volunteer account, browse opportunities, and apply. After acceptance and participation your hours are logged and a certificate is issued.';
        $links = [
            ['label_ar' => 'إنشاء حساب', 'label_en' => 'Register', 'url' => app_url('register.php')],
            ['label_ar' => 'تصفح الفرص', 'label_en' => 'Browse opportunities', 'url' => app_url('opportunities.php')],
        ];
    } else {
        // Search opportunities by keywords
        $like = '%' . $message . '%';
        $stmt = db()->prepare("SELECT id, title_ar, title_en FROM opportunities
            WHERE status='open' AND (
                title_ar LIKE ? OR title_en LIKE ? OR description_ar LIKE ? OR description_en LIKE ?
                OR skills LIKE ? OR location LIKE ? OR category LIKE ?
            ) ORDER BY start_date ASC LIMIT 5");
        $stmt->execute([$like, $like, $like, $like, $like, $like, $like]);
        $found = $stmt->fetchAll();
        if ($found) {
            $answerAr = 'وجدت فرصاً قد تناسب سؤالك:';
            $answerEn = 'I found opportunities that may match your question:';
            foreach ($found as $row) {
                $links[] = ['label_ar' => $row['title_ar'], 'label_en' => $row['title_en'], 'url' => app_url('opportunity.php?id=' . $row['id'])];
            }
        } else {
            $answerAr = 'يمكنني مساعدتك في الفرص، الجهات، الشهادات، الخريطة، المفضلة، أو الحضور. جرّب: "فرص عن بعد" أو "شهادات".';
            $answerEn = 'I can help with opportunities, entities, certificates, map, favorites, or attendance. Try: "remote opportunities" or "certificates".';
            $links = [
                ['label_ar' => 'الفرص', 'label_en' => 'Opportunities', 'url' => app_url('opportunities.php')],
                ['label_ar' => 'الجهات', 'label_en' => 'Entities', 'url' => app_url('associations.php')],
            ];
        }
    }

    return ['ar' => $answerAr, 'en' => $answerEn, 'links' => $links];
}
