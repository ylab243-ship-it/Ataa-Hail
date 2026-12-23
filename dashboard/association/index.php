<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['association']);
$aid = (int) $user['association_id'];

$open = db()->prepare("SELECT COUNT(*) FROM opportunities WHERE association_id = ? AND status = 'open'");
$open->execute([$aid]);
$pending = db()->prepare("SELECT COUNT(*) FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE o.association_id = ? AND a.status = 'pending'");
$pending->execute([$aid]);
$hours = db()->prepare('SELECT COALESCE(SUM(att.hours),0) FROM attendance att JOIN opportunities o ON o.id = att.opportunity_id WHERE o.association_id = ?');
$hours->execute([$aid]);
$vols = db()->prepare("SELECT COUNT(DISTINCT a.user_id) FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE o.association_id = ? AND a.status IN ('accepted','completed')");
$vols->execute([$aid]);
$certs = db()->prepare('SELECT COUNT(*) FROM certificates c JOIN opportunities o ON o.id = c.opportunity_id WHERE o.association_id = ?');
$certs->execute([$aid]);
$recent = db()->prepare('SELECT a.status, a.created_at, u.name, o.title_ar, o.title_en
    FROM applications a
    JOIN users u ON u.id = a.user_id
    JOIN opportunities o ON o.id = a.opportunity_id
    WHERE o.association_id = ? ORDER BY a.id DESC LIMIT 6');
$recent->execute([$aid]);
$opps = db()->prepare('SELECT title_ar, title_en, status, start_date, volunteers_needed FROM opportunities WHERE association_id = ? ORDER BY id DESC LIMIT 4');
$opps->execute([$aid]);

$stats = [
    'open' => (int) $open->fetchColumn(),
    'pending' => (int) $pending->fetchColumn(),
    'hours' => (float) $hours->fetchColumn(),
    'vols' => (int) $vols->fetchColumn(),
    'certs' => (int) $certs->fetchColumn(),
];
$recentRows = $recent->fetchAll();
$oppRows = $opps->fetchAll();
$assocName = loc($user, 'association_name') ?: t('assoc_dashboard');
$isDaleel = ($user['association_slug'] ?? '') === 'daleel';

$dashTitle = t('assoc_dashboard');
$dashPage = 'home';
$dashBodyClass = 'assoc-home';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<section class="assoc-hero">
    <div class="assoc-hero-copy">
        <span class="assoc-kicker"><?= e(t('welcome_back')) ?></span>
        <h2><?= e($user['name']) ?></h2>
        <p><?= e($assocName) ?> — <?= e(t('assoc_home_sub')) ?></p>
        <?php if ($isDaleel): ?>
            <span class="assoc-flag"><i class="fas fa-handshake"></i> <?= e(t('daleel_badge')) ?></span>
        <?php endif; ?>
    </div>
    <div class="assoc-hero-meta">
        <div>
            <small><?= e(t('date')) ?></small>
            <strong><?= e(date('Y/m/d')) ?></strong>
        </div>
        <div>
            <small><?= e(t('permission')) ?></small>
            <strong><?= e(t('perm_' . ($user['permission'] ?: 'manager'))) ?></strong>
        </div>
    </div>
</section>

<div class="kpi-grid">
    <article class="kpi-card kpi-green">
        <i class="fas fa-briefcase"></i>
        <div>
            <h4><?= $stats['open'] ?></h4>
            <p><?= e(t('open_opps')) ?></p>
        </div>
    </article>
    <article class="kpi-card kpi-gold">
        <i class="fas fa-inbox"></i>
        <div>
            <h4><?= $stats['pending'] ?></h4>
            <p><?= e(t('pending_apps')) ?></p>
        </div>
    </article>
    <article class="kpi-card kpi-mint">
        <i class="fas fa-clock"></i>
        <div>
            <h4><?= $stats['hours'] ?></h4>
            <p><?= e(t('logged_hours')) ?></p>
        </div>
    </article>
    <article class="kpi-card kpi-olive">
        <i class="fas fa-users"></i>
        <div>
            <h4><?= $stats['vols'] ?></h4>
            <p><?= e(t('active_vols')) ?></p>
        </div>
    </article>
    <article class="kpi-card kpi-cream">
        <i class="fas fa-certificate"></i>
        <div>
            <h4><?= $stats['certs'] ?></h4>
            <p><?= e(t('issued_certs')) ?></p>
        </div>
    </article>
</div>

<section class="quick-panel">
    <h3><?= e(t('quick_actions')) ?></h3>
    <div class="quick-actions">
        <?php if (can('opportunities')): ?>
            <a href="<?= e(app_url('dashboard/association/opportunity-form.php')) ?>"><i class="fas fa-plus"></i> <?= e(t('new_opportunity')) ?></a>
            <a href="<?= e(app_url('dashboard/association/opportunities.php')) ?>"><i class="fas fa-briefcase"></i> <?= e(t('manage_opps')) ?></a>
        <?php endif; ?>
        <?php if (can('applications')): ?>
            <a href="<?= e(app_url('dashboard/association/applications.php')) ?>"><i class="fas fa-inbox"></i> <?= e(t('manage_apps')) ?></a>
        <?php endif; ?>
        <?php if (can('attendance')): ?>
            <a href="<?= e(app_url('dashboard/association/attendance.php')) ?>"><i class="fas fa-user-check"></i> <?= e(t('attendance')) ?></a>
        <?php endif; ?>
        <?php if (can('stats')): ?>
            <a href="<?= e(app_url('dashboard/association/stats.php')) ?>"><i class="fas fa-chart-pie"></i> <?= e(t('stats')) ?></a>
        <?php endif; ?>
    </div>
</section>

<div class="dash-columns">
    <section class="panel-card dash-panel">
        <div class="panel-head">
            <h3><?= e(t('recent_activity')) ?></h3>
            <?php if (can('applications')): ?>
                <a href="<?= e(app_url('dashboard/association/applications.php')) ?>"><?= e(t('view')) ?></a>
            <?php endif; ?>
        </div>
        <?php if (!$recentRows): ?>
            <p class="empty-line"><?= e(t('no_data')) ?></p>
        <?php else: ?>
            <ul class="timeline">
                <?php foreach ($recentRows as $row): ?>
                    <li>
                        <span class="timeline-dot"></span>
                        <div>
                            <strong><?= e($row['name']) ?></strong>
                            <p><?= e(loc($row, 'title')) ?></p>
                        </div>
                        <span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <section class="panel-card dash-panel">
        <div class="panel-head">
            <h3><?= e(t('latest_opps')) ?></h3>
            <?php if (can('opportunities')): ?>
                <a href="<?= e(app_url('dashboard/association/opportunities.php')) ?>"><?= e(t('view')) ?></a>
            <?php endif; ?>
        </div>
        <?php if (!$oppRows): ?>
            <p class="empty-line"><?= e(t('no_data')) ?></p>
        <?php else: ?>
            <ul class="mini-opps">
                <?php foreach ($oppRows as $row): ?>
                    <li>
                        <div>
                            <strong><?= e(loc($row, 'title')) ?></strong>
                            <p><?= e(format_date($row['start_date'])) ?> · <?= (int) $row['volunteers_needed'] ?> <?= e(t('volunteers')) ?></p>
                        </div>
                        <span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
