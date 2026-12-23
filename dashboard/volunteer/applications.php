<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);
$stmt = db()->prepare('SELECT a.*, o.title_ar, o.title_en, o.start_date, o.end_date, ass.name_ar AS association_name_ar, ass.name_en AS association_name_en
    FROM applications a
    JOIN opportunities o ON o.id = a.opportunity_id
    JOIN associations ass ON ass.id = o.association_id
    WHERE a.user_id = ? ORDER BY a.id DESC');
$stmt->execute([$user['id']]);
$rows = $stmt->fetchAll();
$dashTitle = t('my_applications');
$dashPage = 'apps';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('my_applications')) ?></h2>
        <p><?= e(t('vol_home_sub')) ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(app_url('opportunities.php')) ?>"><i class="fas fa-search"></i> <?= e(t('browse_opps')) ?></a>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-clipboard-list"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('association')) ?></th><th><?= e(t('dates')) ?></th><th><?= e(t('status')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= e(loc($row, 'association_name')) ?></td>
                        <td><?= e(format_date($row['start_date'])) ?> - <?= e(format_date($row['end_date'])) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
