<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['active', 'pending', 'rejected'], true) ? $_POST['status'] : 'pending';
    db()->prepare('UPDATE associations SET status = ? WHERE id = ?')->execute([$status, $id]);
    if ($status === 'active') {
        db()->prepare("UPDATE users SET status = 'active' WHERE association_id = ? AND role = 'association'")->execute([$id]);
    }
    flash('success', t('updated'));
    redirect('dashboard/admin/associations.php');
}

$rows = db()->query('SELECT * FROM associations ORDER BY id DESC')->fetchAll();
$dashTitle = t('associations');
$dashPage = 'assocs';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('associations')) ?></h2>
        <p><?= e(t('admin_sub')) ?></p>
    </div>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-building"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('name')) ?></th><th><?= e(t('email')) ?></th><th><?= e(t('city')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'name')) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= e($row['city']) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <select name="status">
                                    <?php foreach (['pending', 'active', 'rejected'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= e(status_label($st)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn btn-primary btn-sm"><?= e(t('save')) ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
