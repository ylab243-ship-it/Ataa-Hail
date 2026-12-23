<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_assoc_perm('stats');
$aid = (int) $user['association_id'];

$open = db()->prepare("SELECT COUNT(*) FROM opportunities WHERE association_id = ? AND status = 'open'");
$open->execute([$aid]);
$completedOpps = db()->prepare("SELECT COUNT(*) FROM opportunities WHERE association_id = ? AND status = 'completed'");
$completedOpps->execute([$aid]);
$apps = db()->prepare('SELECT a.status, COUNT(*) c FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE o.association_id = ? GROUP BY a.status');
$apps->execute([$aid]);
$appStats = ['pending' => 0, 'accepted' => 0, 'rejected' => 0, 'completed' => 0];
foreach ($apps as $row) {
    $appStats[$row['status']] = (int) $row['c'];
}
$hours = db()->prepare('SELECT COALESCE(SUM(att.hours),0) FROM attendance att JOIN opportunities o ON o.id = att.opportunity_id WHERE o.association_id = ?');
$hours->execute([$aid]);
$hoursVal = (float) $hours->fetchColumn();
$certs = db()->prepare('SELECT COUNT(*) FROM certificates c JOIN opportunities o ON o.id = c.opportunity_id WHERE o.association_id = ?');
$certs->execute([$aid]);
$certsVal = (int) $certs->fetchColumn();
$byOpp = db()->prepare('SELECT o.title_ar, o.title_en, COUNT(DISTINCT a.id) apps, COALESCE(SUM(att.hours),0) hours
    FROM opportunities o
    LEFT JOIN applications a ON a.opportunity_id = o.id
    LEFT JOIN attendance att ON att.opportunity_id = o.id
    WHERE o.association_id = ?
    GROUP BY o.id ORDER BY o.id DESC');
$byOpp->execute([$aid]);
$oppRows = $byOpp->fetchAll();

$chartLabels = array_map(static fn($r) => loc($r, 'title'), $oppRows);
$chartApps = array_map(static fn($r) => (int) $r['apps'], $oppRows);
$chartHours = array_map(static fn($r) => (float) $r['hours'], $oppRows);

$dashTitle = t('stats');
$dashPage = 'stats';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('stats')) ?></h2>
        <p><?= e(t('assoc_home_sub')) ?></p>
    </div>
</div>
<div class="kpi-grid kpi-3">
    <article class="kpi-card kpi-green"><i class="fas fa-briefcase"></i><div><h4><?= (int) $open->fetchColumn() ?></h4><p><?= e(t('open_opps')) ?></p></div></article>
    <article class="kpi-card kpi-olive"><i class="fas fa-flag-checkered"></i><div><h4><?= (int) $completedOpps->fetchColumn() ?></h4><p><?= e(t('completed_opps')) ?></p></div></article>
    <article class="kpi-card kpi-gold"><i class="fas fa-inbox"></i><div><h4><?= $appStats['pending'] ?></h4><p><?= e(t('pending_apps')) ?></p></div></article>
    <article class="kpi-card kpi-mint"><i class="fas fa-user-check"></i><div><h4><?= $appStats['accepted'] ?></h4><p><?= e(t('accepted_apps')) ?></p></div></article>
    <article class="kpi-card kpi-cream"><i class="fas fa-clock"></i><div><h4><?= $hoursVal ?></h4><p><?= e(t('logged_hours')) ?></p></div></article>
    <article class="kpi-card kpi-gold"><i class="fas fa-certificate"></i><div><h4><?= $certsVal ?></h4><p><?= e(t('issued_certs')) ?></p></div></article>
</div>
<div class="charts-grid">
    <section class="panel-card">
        <div class="panel-head"><h3><?= e(t('chart_apps_status')) ?></h3></div>
        <canvas id="appsChart" height="180"></canvas>
    </section>
    <section class="panel-card">
        <div class="panel-head"><h3><?= e(t('chart_hours_by_opp')) ?></h3></div>
        <canvas id="hoursChart" height="180"></canvas>
    </section>
</div>
<div class="panel-card" style="margin-top:1.2rem;">
    <div class="panel-head"><h3><?= e(t('latest_opps')) ?></h3></div>
    <?php if (!$oppRows): ?>
        <div class="table-empty"><i class="fas fa-chart-pie"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('manage_apps')) ?></th><th><?= e(t('logged_hours')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($oppRows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= (int) $row['apps'] ?></td>
                        <td><?= (float) $row['hours'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const appsCtx = document.getElementById('appsChart');
const hoursCtx = document.getElementById('hoursChart');
if (appsCtx && window.Chart) {
    new Chart(appsCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode([t('status_pending'), t('status_accepted'), t('status_rejected'), t('status_completed')], JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                data: <?= json_encode(array_values($appStats)) ?>,
                backgroundColor: ['#c49a5a', '#2f6b4f', '#b42318', '#3538cd']
            }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
}
if (hoursCtx && window.Chart) {
    new Chart(hoursCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
            datasets: [{
                label: <?= json_encode(t('logged_hours'), JSON_UNESCAPED_UNICODE) ?>,
                data: <?= json_encode($chartHours) ?>,
                backgroundColor: '#4a7c59'
            }, {
                label: <?= json_encode(t('manage_apps'), JSON_UNESCAPED_UNICODE) ?>,
                data: <?= json_encode($chartApps) ?>,
                backgroundColor: '#c49a5a'
            }]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
}
</script>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
