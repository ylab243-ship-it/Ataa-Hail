<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $status = in_array($_POST['status'] ?? '', ['active', 'pending', 'blocked'], true) ? $_POST['status'] : 'pending';
    if ($id !== (int) $user['id']) {
        db()->prepare('UPDATE users SET status = ? WHERE id = ?')->execute([$status, $id]);
        flash('success', t('updated'));
    }
    redirect('dashboard/admin/users.php');
}

$rows = db()->query('SELECT u.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en FROM users u LEFT JOIN associations a ON a.id = u.association_id ORDER BY u.id DESC')->fetchAll();
$dashTitle = t('users');
$dashPage = 'users';
require dirname(__DIR__, 2) . '/includes/dash-start.php';

$roleMap = [
    'volunteer' => t('type_volunteer'),
    'association' => t('type_association'),
    'admin' => t('platform_admin'),
];
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('users')) ?></h2>
        <p><?= e(t('admin_sub')) ?></p>
    </div>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-users"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('name')) ?></th><th><?= e(t('email')) ?></th><th><?= e(t('role')) ?></th><th><?= e(t('association')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= e($roleMap[$row['role']] ?? $row['role']) ?></td>
                        <td><?= e(loc($row, 'association_name') ?: '-') ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <select name="status">
                                    <?php foreach (['active', 'pending', 'blocked'] as $st): ?>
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
