<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);

$apps = db()->prepare('SELECT COUNT(*) FROM applications WHERE user_id = ?');
$apps->execute([$user['id']]);
$hours = db()->prepare('SELECT COALESCE(SUM(hours),0) FROM attendance WHERE user_id = ?');
$hours->execute([$user['id']]);
$certs = db()->prepare('SELECT COUNT(*) FROM certificates WHERE user_id = ?');
$certs->execute([$user['id']]);
$recent = db()->prepare('SELECT a.*, o.title_ar, o.title_en FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE a.user_id = ? ORDER BY a.id DESC LIMIT 5');
$recent->execute([$user['id']]);
$recentRows = $recent->fetchAll();

$dashTitle = t('vol_dashboard');
$dashPage = 'home';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('welcome')) ?>، <?= e($user['name']) ?></h2>
        <p><?= e(t('vol_home_sub')) ?></p>
    </div>
    <a class="btn btn-gold" href="<?= e(app_url('opportunities.php')) ?>"><i class="fas fa-search"></i> <?= e(t('browse_opps')) ?></a>
</div>
<div class="kpi-grid kpi-4">
    <article class="kpi-card kpi-green"><i class="fas fa-clipboard-list"></i><div><h4><?= (int) $apps->fetchColumn() ?></h4><p><?= e(t('my_applications')) ?></p></div></article>
    <article class="kpi-card kpi-gold"><i class="fas fa-clock"></i><div><h4><?= (float) $hours->fetchColumn() ?></h4><p><?= e(t('total_hours')) ?></p></div></article>
    <article class="kpi-card kpi-mint"><i class="fas fa-certificate"></i><div><h4><?= (int) $certs->fetchColumn() ?></h4><p><?= e(t('my_certificates')) ?></p></div></article>
    <article class="kpi-card kpi-cream"><i class="fas fa-map-marker-alt"></i><div><h4><?= e($user['city'] ?: '-') ?></h4><p><?= e(t('city')) ?></p></div></article>
</div>
<section class="panel-card dash-panel">
    <div class="panel-head">
        <h3><?= e(t('recent_activity')) ?></h3>
        <a href="<?= e(app_url('dashboard/volunteer/applications.php')) ?>"><?= e(t('view')) ?></a>
    </div>
    <?php if (!$recentRows): ?>
        <div class="table-empty"><i class="fas fa-inbox"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('created_at')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($recentRows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td><?= e(format_date($row['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
