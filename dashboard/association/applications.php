<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_assoc_perm('applications');
$aid = (int) $user['association_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $stmt = db()->prepare('SELECT a.* FROM applications a JOIN opportunities o ON o.id = a.opportunity_id WHERE a.id = ? AND o.association_id = ?');
    $stmt->execute([$id, $aid]);
    $app = $stmt->fetch();
    if ($app) {
        if ($action === 'accept') {
            db()->prepare("UPDATE applications SET status = 'accepted' WHERE id = ?")->execute([$id]);
            flash('success', t('updated'));
        } elseif ($action === 'reject') {
            db()->prepare("UPDATE applications SET status = 'rejected' WHERE id = ?")->execute([$id]);
            flash('success', t('updated'));
        } elseif ($action === 'complete') {
            issue_certificate($id, (int) $user['id']);
            flash('success', t('issued'));
        }
    }
    redirect('dashboard/association/applications.php');
}

$filter = $_GET['status'] ?? '';
$sql = 'SELECT a.*, u.name, u.email, u.phone, o.title_ar, o.title_en
    FROM applications a
    JOIN users u ON u.id = a.user_id
    JOIN opportunities o ON o.id = a.opportunity_id
    WHERE o.association_id = ?';
$params = [$aid];
if (in_array($filter, ['pending', 'accepted', 'rejected', 'completed'], true)) {
    $sql .= ' AND a.status = ?';
    $params[] = $filter;
}
$sql .= ' ORDER BY a.id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$dashTitle = t('manage_apps');
$dashPage = 'apps';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('manage_apps')) ?></h2>
        <p><?= e(t('assoc_home_sub')) ?></p>
    </div>
    <form method="get" class="inline-form">
        <select name="status">
            <option value=""><?= e(t('all')) ?></option>
            <?php foreach (['pending', 'accepted', 'rejected', 'completed'] as $st): ?>
                <option value="<?= $st ?>" <?= $filter === $st ? 'selected' : '' ?>><?= e(status_label($st)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-secondary btn-sm" type="submit"><?= e(t('filter')) ?></button>
    </form>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-inbox"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('volunteer')) ?></th><th><?= e(t('opportunity')) ?></th><th><?= e(t('message')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?><br><small><?= e($row['email']) ?></small></td>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= e($row['message']) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td>
                            <div class="row-actions">
                                <?php if ($row['status'] === 'pending'): ?>
                                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><input type="hidden" name="action" value="accept"><button class="btn btn-primary btn-sm"><?= e(t('accept')) ?></button></form>
                                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><input type="hidden" name="action" value="reject"><button class="btn btn-danger btn-sm"><?= e(t('reject')) ?></button></form>
                                <?php elseif ($row['status'] === 'accepted'): ?>
                                    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><input type="hidden" name="action" value="complete"><button class="btn btn-gold btn-sm"><?= e(t('complete')) ?></button></form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
