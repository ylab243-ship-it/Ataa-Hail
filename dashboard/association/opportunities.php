<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_assoc_perm('opportunities');
$aid = (int) $user['association_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $check = db()->prepare('SELECT id FROM opportunities WHERE id = ? AND association_id = ?');
    $check->execute([$id, $aid]);
    if ($check->fetch()) {
        if ($action === 'delete') {
            db()->prepare('DELETE FROM opportunities WHERE id = ?')->execute([$id]);
            flash('success', t('deleted'));
        } elseif ($action === 'close') {
            db()->prepare("UPDATE opportunities SET status = 'closed' WHERE id = ?")->execute([$id]);
            flash('success', t('updated'));
        } elseif ($action === 'open') {
            db()->prepare("UPDATE opportunities SET status = 'open' WHERE id = ?")->execute([$id]);
            flash('success', t('updated'));
        }
    }
    redirect('dashboard/association/opportunities.php');
}

$stmt = db()->prepare('SELECT o.*, (SELECT COUNT(*) FROM applications a WHERE a.opportunity_id = o.id) AS apps_count
    FROM opportunities o WHERE o.association_id = ? ORDER BY o.id DESC');
$stmt->execute([$aid]);
$rows = $stmt->fetchAll();

$dashTitle = t('manage_opps');
$dashPage = 'opps';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('manage_opps')) ?></h2>
        <p><?= e(t('assoc_home_sub')) ?></p>
    </div>
    <a class="btn btn-primary" href="<?= e(app_url('dashboard/association/opportunity-form.php')) ?>"><i class="fas fa-plus"></i> <?= e(t('new_opportunity')) ?></a>
</div>
<div class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-briefcase"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('opportunity')) ?></th><th><?= e(t('category')) ?></th><th><?= e(t('dates')) ?></th><th><?= e(t('manage_apps')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= e(category_label($row['category'])) ?></td>
                        <td><?= e(format_date($row['start_date'])) ?></td>
                        <td><?= (int) $row['apps_count'] ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td>
                            <div class="row-actions">
                                <a class="btn btn-secondary btn-sm" href="<?= e(app_url('dashboard/association/opportunity-form.php?id=' . $row['id'])) ?>"><?= e(t('edit')) ?></a>
                                <form method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <input type="hidden" name="action" value="<?= $row['status'] === 'open' ? 'close' : 'open' ?>">
                                    <button class="btn btn-sm btn-secondary" type="submit"><?= e($row['status'] === 'open' ? t('close_opp') : t('open_opp')) ?></button>
                                </form>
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
