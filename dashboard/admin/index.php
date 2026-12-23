<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['admin']);
$stats = public_stats();
$pendingAssoc = (int) db()->query("SELECT COUNT(*) FROM associations WHERE status = 'pending'")->fetchColumn();
$pendingUsers = (int) db()->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();

$dashTitle = t('admin_panel');
$dashPage = 'home';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('welcome')) ?>، <?= e($user['name']) ?></h2>
        <p><?= e(t('admin_sub')) ?></p>
    </div>
</div>
<div class="kpi-grid kpi-3">
    <article class="kpi-card kpi-green"><i class="fas fa-users"></i><div><h4><?= $stats['volunteers'] ?></h4><p><?= e(t('stat_volunteers')) ?></p></div></article>
    <article class="kpi-card kpi-olive"><i class="fas fa-building"></i><div><h4><?= $stats['associations'] ?></h4><p><?= e(t('associations')) ?></p></div></article>
    <article class="kpi-card kpi-mint"><i class="fas fa-briefcase"></i><div><h4><?= $stats['opportunities'] ?></h4><p><?= e(t('stat_opps')) ?></p></div></article>
    <article class="kpi-card kpi-gold"><i class="fas fa-certificate"></i><div><h4><?= $stats['certificates'] ?></h4><p><?= e(t('issued_certs')) ?></p></div></article>
    <article class="kpi-card kpi-cream"><i class="fas fa-hourglass-half"></i><div><h4><?= $pendingAssoc ?></h4><p><?= e(t('pending_assocs')) ?></p></div></article>
    <article class="kpi-card kpi-gold"><i class="fas fa-user-clock"></i><div><h4><?= $pendingUsers ?></h4><p><?= e(t('pending_users')) ?></p></div></article>
</div>
<?php
$openCount = (int) db()->query("SELECT COUNT(*) FROM opportunities WHERE status='open'")->fetchColumn();
$completedCount = (int) db()->query("SELECT COUNT(*) FROM opportunities WHERE status='completed'")->fetchColumn();
$closedCount = (int) db()->query("SELECT COUNT(*) FROM opportunities WHERE status='closed'")->fetchColumn();
?>
<div class="charts-grid">
    <section class="panel-card">
        <div class="panel-head"><h3><?= e(t('chart_platform_overview')) ?></h3></div>
        <canvas id="adminChart" height="180"></canvas>
    </section>
    <section class="panel-card">
        <div class="panel-head"><h3><?= e(t('chart_opps_status')) ?></h3></div>
        <canvas id="adminOppsChart" height="180"></canvas>
    </section>
</div>
<section class="quick-panel">
    <h3><?= e(t('quick_actions')) ?></h3>
    <div class="quick-actions">
        <a href="<?= e(app_url('dashboard/admin/associations.php')) ?>"><i class="fas fa-building"></i> <?= e(t('associations')) ?></a>
        <a href="<?= e(app_url('dashboard/admin/users.php')) ?>"><i class="fas fa-users"></i> <?= e(t('users')) ?></a>
        <a href="<?= e(app_url('dashboard/admin/opportunities.php')) ?>"><i class="fas fa-briefcase"></i> <?= e(t('manage_opps')) ?></a>
        <a href="<?= e(app_url('dashboard/admin/feedback.php')) ?>"><i class="fas fa-comments"></i> <?= e(t('feedback')) ?></a>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
if (window.Chart) {
    new Chart(document.getElementById('adminChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode([t('stat_volunteers'), t('associations'), t('stat_opps'), t('issued_certs'), t('total_hours')], JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                data: <?= json_encode([$stats['volunteers'], $stats['associations'], $stats['opportunities'], $stats['certificates'], $stats['hours']]) ?>,
                backgroundColor: ['#2f6b4f', '#4a7c59', '#c49a5a', '#3538cd', '#8d6a2f']
            }]
        },
        options: { plugins: { legend: { display: false } } }
    });
    new Chart(document.getElementById('adminOppsChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode([t('status_open'), t('status_closed'), t('status_completed')], JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                data: <?= json_encode([$openCount, $closedCount, $completedCount]) ?>,
                backgroundColor: ['#2f6b4f', '#b42318', '#3538cd']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
}
</script>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
