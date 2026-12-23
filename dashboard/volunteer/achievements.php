<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);
$stats = volunteer_stats((int) $user['id']);
$badges = volunteer_badges((int) $user['id']);
$level = volunteer_level((int) $user['id']);
$certs = db()->prepare('SELECT c.*, o.title_ar, o.title_en FROM certificates c JOIN opportunities o ON o.id = c.opportunity_id WHERE c.user_id = ? ORDER BY c.id DESC');
$certs->execute([(int) $user['id']]);
$certRows = $certs->fetchAll();

$dashTitle = t('achievements');
$dashPage = 'achievements';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('achievements')) ?></h2>
        <p><?= e(t('achievements_sub')) ?></p>
    </div>
</div>
<div class="level-banner level-<?= e($level['code']) ?>">
    <i class="fas fa-medal"></i>
    <div>
        <small><?= e(t('volunteer_level')) ?></small>
        <strong><?= e(is_ar() ? $level['ar'] : $level['en']) ?></strong>
    </div>
</div>
<div class="kpi-grid kpi-4">
    <article class="kpi-card kpi-green"><i class="fas fa-clipboard-list"></i><div><h4><?= $stats['applications'] ?></h4><p><?= e(t('my_applications')) ?></p></div></article>
    <article class="kpi-card kpi-gold"><i class="fas fa-clock"></i><div><h4><?= $stats['hours'] ?></h4><p><?= e(t('total_hours')) ?></p></div></article>
    <article class="kpi-card kpi-mint"><i class="fas fa-certificate"></i><div><h4><?= $stats['certificates'] ?></h4><p><?= e(t('my_certificates')) ?></p></div></article>
    <article class="kpi-card kpi-cream"><i class="fas fa-flag-checkered"></i><div><h4><?= $stats['completed'] ?></h4><p><?= e(t('completed_apps')) ?></p></div></article>
</div>
<section class="panel-card" style="margin-bottom:1.2rem;">
    <div class="panel-head"><h3><?= e(t('badges')) ?></h3></div>
    <?php if (!$badges): ?>
        <div class="table-empty"><i class="fas fa-award"></i><?= e(t('no_badges_yet')) ?></div>
    <?php else: ?>
        <div class="badge-grid">
            <?php foreach ($badges as $b): ?>
                <div class="ach-badge">
                    <i class="fas <?= e($b['icon']) ?>"></i>
                    <strong><?= e(is_ar() ? $b['ar'] : $b['en']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<section class="panel-card">
    <div class="panel-head"><h3><?= e(t('my_certificates')) ?></h3></div>
    <?php if (!$certRows): ?>
        <div class="table-empty"><i class="fas fa-certificate"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('hours')) ?></th><th><?= e(t('cert_code')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($certRows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= (float) $row['hours'] ?></td>
                        <td><?= e($row['certificate_code']) ?></td>
                        <td><a class="btn btn-secondary btn-sm" href="<?= e(app_url('certificate.php?code=' . urlencode($row['certificate_code']))) ?>"><?= e(t('view_cert')) ?></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
