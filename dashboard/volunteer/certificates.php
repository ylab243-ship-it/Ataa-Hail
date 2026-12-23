<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);
$stmt = db()->prepare('SELECT c.*, o.title_ar, o.title_en FROM certificates c JOIN opportunities o ON o.id = c.opportunity_id WHERE c.user_id = ? ORDER BY c.id DESC');
$stmt->execute([$user['id']]);
$rows = $stmt->fetchAll();
$dashTitle = t('my_certificates');
$dashPage = 'certs';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('my_certificates')) ?></h2>
        <p><?= e(t('cert_desc')) ?></p>
    </div>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-certificate"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('hours')) ?></th><th><?= e(t('cert_code')) ?></th><th><?= e(t('cert_date')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= (float) $row['hours'] ?></td>
                        <td><?= e($row['certificate_code']) ?></td>
                        <td><?= e(format_date($row['issued_at'])) ?></td>
                        <td><a class="btn btn-gold btn-sm" href="<?= e(app_url('certificate.php?code=' . $row['certificate_code'])) ?>"><?= e(t('view_cert')) ?></a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
