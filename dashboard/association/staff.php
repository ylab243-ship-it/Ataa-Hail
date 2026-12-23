<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_assoc_perm('manager');
$aid = (int) $user['association_id'];
$perms = ['manager', 'opportunities', 'applications', 'attendance', 'stats'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? 'add';
    if ($action === 'add') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $permission = in_array($_POST['permission'] ?? '', $perms, true) ? $_POST['permission'] : 'stats';
        if ($name === '' || $email === '' || strlen($password) < 6) {
            flash('error', t('fill_required'));
        } else {
            $exists = db()->prepare('SELECT id FROM users WHERE email = ?');
            $exists->execute([$email]);
            if ($exists->fetch()) {
                flash('error', t('email_exists'));
            } else {
                db()->prepare('INSERT INTO users (name, email, password, role, association_id, permission, status) VALUES (?,?,?,?,?,?,?)')
                    ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'association', $aid, $permission, 'active']);
                flash('success', t('saved'));
            }
        }
    } elseif ($action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $permission = in_array($_POST['permission'] ?? '', $perms, true) ? $_POST['permission'] : 'stats';
        if ($id !== (int) $user['id']) {
            db()->prepare('UPDATE users SET permission = ? WHERE id = ? AND association_id = ? AND role = "association"')
                ->execute([$permission, $id, $aid]);
            flash('success', t('updated'));
        }
    }
    redirect('dashboard/association/staff.php');
}

$staff = db()->prepare('SELECT * FROM users WHERE association_id = ? AND role = "association" ORDER BY id');
$staff->execute([$aid]);

$dashTitle = t('staff');
$dashPage = 'staff';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('staff')) ?></h2>
        <p><?= e(t('staff_sub')) ?></p>
    </div>
</div>
<div class="panel-card" style="margin-bottom:1.3rem;">
    <h3><?= e(t('add_staff')) ?></h3>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <div class="form-group"><label><?= e(t('full_name')) ?></label><input name="name" required></div>
        <div class="form-group"><label><?= e(t('email')) ?></label><input type="email" name="email" required></div>
        <div class="form-group"><label><?= e(t('password')) ?></label><input type="password" name="password" required></div>
        <div class="form-group">
            <label><?= e(t('permission')) ?></label>
            <select name="permission">
                <?php foreach ($perms as $p): ?>
                    <option value="<?= $p ?>"><?= e(t('perm_' . $p)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group"><button class="btn btn-primary" type="submit"><?= e(t('add')) ?></button></div>
    </form>
</div>
<div class="panel-card">
    <div class="table-wrap">
        <table class="data">
            <thead><tr><th><?= e(t('name')) ?></th><th><?= e(t('email')) ?></th><th><?= e(t('permission')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
            <tbody>
            <?php foreach ($staff as $row): ?>
                <tr>
                    <td><?= e($row['name']) ?></td>
                    <td><?= e($row['email']) ?></td>
                    <td><?= e(t('perm_' . $row['permission'])) ?></td>
                    <td>
                        <?php if ((int) $row['id'] !== (int) $user['id']): ?>
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <select name="permission">
                                <?php foreach ($perms as $p): ?>
                                    <option value="<?= $p ?>" <?= $row['permission'] === $p ? 'selected' : '' ?>><?= e(t('perm_' . $p)) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-secondary btn-sm"><?= e(t('save')) ?></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
