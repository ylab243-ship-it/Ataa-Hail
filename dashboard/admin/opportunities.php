<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['admin']);
$rows = db()->query('SELECT o.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en FROM opportunities o JOIN associations a ON a.id = o.association_id ORDER BY o.id DESC')->fetchAll();
$dashTitle = t('manage_opps');
$dashPage = 'opps';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('manage_opps')) ?></h2>
        <p><?= e(t('admin_sub')) ?></p>
    </div>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-briefcase"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('association')) ?></th><th><?= e(t('category')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('view')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= e(loc($row, 'association_name')) ?></td>
                        <td><?= e(category_label($row['category'])) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td><a class="btn btn-secondary btn-sm" href="<?= e(app_url('opportunity.php?id=' . $row['id'])) ?>"><?= e(t('view')) ?></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
