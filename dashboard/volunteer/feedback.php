<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);

$completed = db()->prepare("SELECT o.id, o.title_ar, o.title_en
    FROM applications a JOIN opportunities o ON o.id = a.opportunity_id
    WHERE a.user_id = ? AND a.status = 'completed' ORDER BY a.id DESC");
$completed->execute([(int) $user['id']]);
$opps = $completed->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $type = $_POST['type'] ?? 'review';
    if (!in_array($type, ['review', 'suggestion', 'complaint'], true)) {
        $type = 'review';
    }
    $message = trim((string) ($_POST['message'] ?? ''));
    $rating = (int) ($_POST['rating'] ?? 0);
    $oppId = (int) ($_POST['opportunity_id'] ?? 0) ?: null;
    if ($message === '' || ($type === 'review' && ($rating < 1 || $rating > 5))) {
        flash('error', t('fill_required'));
    } else {
        db()->prepare('INSERT INTO feedback (user_id, opportunity_id, rating, type, message) VALUES (?,?,?,?,?)')
            ->execute([(int) $user['id'], $oppId, $type === 'review' ? $rating : null, $type, $message]);
        flash('success', t('feedback_ok'));
        redirect('dashboard/volunteer/feedback.php');
    }
}

$mine = db()->prepare('SELECT f.*, o.title_ar, o.title_en FROM feedback f LEFT JOIN opportunities o ON o.id = f.opportunity_id WHERE f.user_id = ? ORDER BY f.id DESC');
$mine->execute([(int) $user['id']]);
$rows = $mine->fetchAll();

$dashTitle = t('feedback');
$dashPage = 'feedback';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('feedback')) ?></h2>
        <p><?= e(t('feedback_sub')) ?></p>
    </div>
</div>
<section class="panel-card" style="margin-bottom:1.2rem;">
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <div class="form-group">
            <label><?= e(t('feedback_type')) ?></label>
            <select name="type" id="feedbackType">
                <option value="review"><?= e(t('type_review')) ?></option>
                <option value="suggestion"><?= e(t('type_suggestion')) ?></option>
                <option value="complaint"><?= e(t('type_complaint')) ?></option>
            </select>
        </div>
        <div class="form-group" id="ratingGroup">
            <label><?= e(t('rating')) ?></label>
            <select name="rating">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <option value="<?= $i ?>"><?= $i ?> ★</option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="form-group full">
            <label><?= e(t('opportunity')) ?> (<?= e(t('optional')) ?>)</label>
            <select name="opportunity_id">
                <option value="">—</option>
                <?php foreach ($opps as $o): ?>
                    <option value="<?= (int) $o['id'] ?>"><?= e(loc($o, 'title')) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group full">
            <label><?= e(t('message')) ?></label>
            <textarea name="message" required></textarea>
        </div>
        <div class="form-group"><button class="btn btn-primary" type="submit"><?= e(t('send')) ?></button></div>
    </form>
</section>
<section class="panel-card">
    <div class="panel-head"><h3><?= e(t('my_feedback')) ?></h3></div>
    <?php if (!$rows): ?>
        <div class="table-empty"><i class="fas fa-comment"></i><?= e(t('no_data')) ?></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th><?= e(t('feedback_type')) ?></th><th><?= e(t('opportunity')) ?></th><th><?= e(t('rating')) ?></th><th><?= e(t('message')) ?></th><th><?= e(t('created_at')) ?></th></tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= e(t('type_' . $row['type'])) ?></td>
                        <td><?= e($row['title_ar'] ? loc($row, 'title') : '-') ?></td>
                        <td><?= $row['rating'] ? ((int) $row['rating'] . ' ★') : '-' ?></td>
                        <td><?= e($row['message']) ?></td>
                        <td><?= e(format_date($row['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<script>
document.getElementById('feedbackType')?.addEventListener('change', (e) => {
    document.getElementById('ratingGroup').style.display = e.target.value === 'review' ? '' : 'none';
});
</script>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
