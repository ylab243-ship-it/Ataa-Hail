<?php
require_once __DIR__ . '/includes/init.php';

$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
$stmt = db()->prepare('SELECT o.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en
    FROM opportunities o JOIN associations a ON a.id = o.association_id WHERE o.qr_token = ? LIMIT 1');
$stmt->execute([$token]);
$item = $stmt->fetch();

$pageTitle = t('qr_checkin');
$bodyClass = 'page-body';
$msg = null;
$msgType = 'info';

if (!$item) {
    $pageHeroTitle = t('qr_checkin');
    $pageHeroSub = t('qr_invalid');
    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/includes/page-hero.php';
    echo '<section class="inner-section"><div class="container"><div class="panel-card"><div class="alert alert-error">' . e(t('qr_invalid')) . '</div></div></div></section>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$user = current_user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $user = require_login();
    if ($user['role'] !== 'volunteer') {
        flash('error', t('no_permission'));
        redirect('checkin.php?token=' . urlencode($token));
    }
    $appStmt = db()->prepare("SELECT * FROM applications WHERE opportunity_id = ? AND user_id = ? AND status IN ('accepted','completed') LIMIT 1");
    $appStmt->execute([(int) $item['id'], (int) $user['id']]);
    $app = $appStmt->fetch();
    if (!$app) {
        flash('error', t('qr_not_accepted'));
        redirect('checkin.php?token=' . urlencode($token));
    }
    $today = date('Y-m-d');
    $dup = db()->prepare('SELECT id FROM attendance WHERE application_id = ? AND attend_date = ? LIMIT 1');
    $dup->execute([(int) $app['id'], $today]);
    if ($dup->fetch()) {
        flash('info', t('qr_already'));
        redirect('checkin.php?token=' . urlencode($token));
    }
    $hours = max(1, (float) $item['hours_required'] > 0 ? min(4, (float) $item['hours_required']) : 2);
    db()->prepare('INSERT INTO attendance (application_id, opportunity_id, user_id, attend_date, hours, notes, recorded_by) VALUES (?,?,?,?,?,?,?)')
        ->execute([(int) $app['id'], (int) $item['id'], (int) $user['id'], $today, $hours, 'QR check-in', (int) $user['id']]);
    notify_user(
        (int) $user['id'],
        'تم تسجيل حضورك',
        'Attendance recorded',
        'تم تسجيل حضورك في: ' . $item['title_ar'],
        'Your attendance was recorded for: ' . $item['title_en'],
        'dashboard/volunteer/index.php',
        'attendance'
    );
    flash('success', t('qr_success'));
    redirect('checkin.php?token=' . urlencode($token));
}

$pageHeroTitle = t('qr_checkin');
$pageHeroSub = loc($item, 'title');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';
?>
<section class="inner-section">
    <div class="container" style="max-width:720px;">
        <div class="panel-card">
            <?php render_flash(); ?>
            <div class="opp-tags" style="margin-bottom:1rem;">
                <span class="badge badge-open"><?= e(loc($item, 'association_name')) ?></span>
                <span class="badge badge-completed"><?= e(format_date($item['start_date'])) ?></span>
            </div>
            <h3><?= e(loc($item, 'title')) ?></h3>
            <p><?= e(t('qr_checkin_hint')) ?></p>
            <?php if (!$user): ?>
                <a class="btn btn-primary" href="<?= e(app_url('login.php')) ?>"><?= e(t('login_to_checkin')) ?></a>
            <?php elseif ($user['role'] !== 'volunteer'): ?>
                <div class="alert alert-info"><?= e(t('qr_volunteers_only')) ?></div>
            <?php else: ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= e($token) ?>">
                    <button class="btn btn-gold" type="submit"><i class="fas fa-qrcode"></i> <?= e(t('confirm_attendance')) ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
