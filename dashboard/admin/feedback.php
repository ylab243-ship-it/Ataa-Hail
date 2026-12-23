<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    db()->prepare("UPDATE feedback SET status = 'reviewed' WHERE id = ?")->execute([$id]);
    flash('success', t('updated'));
    redirect('dashboard/admin/feedback.php');
}

$rows = db()->query('SELECT f.*, u.name, o.title_ar, o.title_en
    FROM feedback f
    JOIN users u ON u.id = f.user_id
    LEFT JOIN opportunities o ON o.id = f.opportunity_id
    ORDER BY f.id DESC')->fetchAll();

$dashTitle = t('feedback');
$dashPage = 'feedback';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('feedback')) ?></h2>
        <p><?= e(t('admin_sub')) ?></p>
    </div>
</div>
<section class="panel-card">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-comments"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('volunteer')) ?></th><th><?= e(t('feedback_type')) ?></th><th><?= e(t('rating')) ?></th><th><?= e(t('message')) ?></th><th><?= e(t('status')) ?></th><th><?= e(t('actions')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e(t('type_' . $row['type'])) ?></td>
                        <td><?= $row['rating'] ? ((int) $row['rating'] . ' ★') : '-' ?></td>
                        <td><?= e($row['message']) ?><?php if ($row['title_ar']): ?><br><small><?= e(loc($row, 'title')) ?></small><?php endif; ?></td>
                        <td><span class="badge badge-<?= $row['status'] === 'new' ? 'pending' : 'accepted' ?>"><?= e($row['status']) ?></span></td>
                        <td>
                            <?php if ($row['status'] === 'new'): ?>
                                <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $row['id'] ?>"><button class="btn btn-secondary btn-sm"><?= e(t('mark_reviewed')) ?></button></form>
                            <?php else: ?>-<?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
