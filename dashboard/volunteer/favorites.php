<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);

$stmt = db()->prepare('SELECT o.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en, f.created_at AS favorited_at,
    (SELECT COUNT(*) FROM applications ap WHERE ap.opportunity_id = o.id AND ap.status IN ("accepted","completed")) AS taken
    FROM favorites f
    JOIN opportunities o ON o.id = f.opportunity_id
    JOIN associations a ON a.id = o.association_id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC');
$stmt->execute([(int) $user['id']]);
$rows = $stmt->fetchAll();

$dashTitle = t('my_favorites');
$dashPage = 'favorites';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('my_favorites')) ?></h2>
        <p><?= e(t('favorites_sub')) ?></p>
    </div>
    <a class="btn btn-gold" href="<?= e(app_url('opportunities.php')) ?>"><i class="fas fa-search"></i> <?= e(t('browse_opps')) ?></a>
</div>
<section class="panel-card dash-panel">
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-heart"></i><?= e(t('no_favorites')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th><?= e(t('opportunity')) ?></th>
                        <th><?= e(t('association')) ?></th>
                        <th><?= e(t('location')) ?></th>
                        <th><?= e(t('dates')) ?></th>
                        <th><?= e(t('status')) ?></th>
                        <th><?= e(t('actions')) ?></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(loc($row, 'title')) ?></td>
                        <td><?= e(loc($row, 'association_name')) ?></td>
                        <td><?= e($row['location']) ?></td>
                        <td><?= e(format_date($row['start_date'])) ?></td>
                        <td><span class="badge badge-<?= e($row['status']) ?>"><?= e(status_label($row['status'])) ?></span></td>
                        <td class="row-actions">
                            <a class="btn btn-secondary btn-sm" href="<?= e(app_url('opportunity.php?id=' . $row['id'])) ?>"><?= e(t('view')) ?></a>
                            <button type="button"
                                class="fav-btn active"
                                data-id="<?= (int) $row['id'] ?>"
                                data-logged-in="1"
                                data-remove-row="1"
                                aria-pressed="true"
                                title="<?= e(t('remove_favorite')) ?>">
                                <i class="fas fa-heart"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
