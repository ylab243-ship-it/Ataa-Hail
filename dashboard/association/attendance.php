<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_assoc_perm('attendance');
$aid = (int) $user['association_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $appId = (int) ($_POST['application_id'] ?? 0);
    $hours = (float) ($_POST['hours'] ?? 0);
    $date = $_POST['attend_date'] ?: date('Y-m-d');
    $notes = trim((string) ($_POST['notes'] ?? ''));
    $stmt = db()->prepare("SELECT a.* FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE a.id = ? AND o.association_id = ? AND a.status IN ('accepted','completed')");
    $stmt->execute([$appId, $aid]);
    $app = $stmt->fetch();
    if ($app && $hours > 0) {
        db()->prepare('INSERT INTO attendance (application_id, opportunity_id, user_id, attend_date, hours, notes, recorded_by) VALUES (?,?,?,?,?,?,?)')
            ->execute([$appId, $app['opportunity_id'], $app['user_id'], $date, $hours, $notes, $user['id']]);
        flash('success', t('hours_recorded'));
    }
    redirect('dashboard/association/attendance.php');
}

$apps = db()->prepare("SELECT a.id, u.name, o.title_ar, o.title_en
    FROM applications a
    JOIN users u ON u.id = a.user_id
    JOIN opportunities o ON o.id = a.opportunity_id
    WHERE o.association_id = ? AND a.status IN ('accepted','completed')
    ORDER BY a.id DESC");
$apps->execute([$aid]);
$appRows = $apps->fetchAll();
$records = db()->prepare('SELECT att.*, u.name, o.title_ar, o.title_en
    FROM attendance att
    JOIN users u ON u.id = att.user_id
    JOIN opportunities o ON o.id = att.opportunity_id
    WHERE o.association_id = ? ORDER BY att.id DESC');
$records->execute([$aid]);
$recordRows = $records->fetchAll();

$dashTitle = t('attendance');
$dashPage = 'att';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('attendance')) ?></h2>
        <p><?= e(t('assoc_home_sub')) ?></p>
    </div>
</div>
<div class="panel-card" style="margin-bottom:1.3rem;">
    <h3><?= e(t('hours_log')) ?></h3>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <div class="form-group full">
            <label><?= e(t('volunteer')) ?></label>
            <select name="application_id" required>
                <option value=""><?= e(t('volunteer')) ?></option>
                <?php foreach ($appRows as $app): ?>
                    <option value="<?= (int) $app['id'] ?>"><?= e($app['name']) ?> - <?= e(loc($app, 'title')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><label><?= e(t('date')) ?></label><input type="date" name="attend_date" value="<?= date('Y-m-d') ?>" required></div>
        <div class="form-group"><label><?= e(t('hours')) ?></label><input type="number" step="0.5" name="hours" required></div>
        <div class="form-group full"><label><?= e(t('notes')) ?></label><input name="notes"></div>
        <div class="form-group"><button class="btn btn-primary" type="submit"><?= e(t('record_hours')) ?></button></div>
    </form>
</div>
<div class="panel-card">
    <?php if (!$recordRows): ?>
        <div class="table-empty"><i class="fas fa-clock"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('volunteer')) ?></th><th><?= e(t('opportunity')) ?></th><th><?= e(t('date')) ?></th><th><?= e(t('hours')) ?></th><th><?= e(t('notes')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($recordRows as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= e(format_date($row['attend_date'])) ?></td>
                        <td><?= (float) $row['hours'] ?></td>
                        <td><?= e($row['notes']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
