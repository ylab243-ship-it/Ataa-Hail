<?php
require_once __DIR__ . '/includes/init.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT o.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en,
    a.slug AS association_slug, a.logo AS association_logo, a.field_ar AS association_field_ar,
    a.field_en AS association_field_en, a.city AS association_city
    FROM opportunities o JOIN associations a ON a.id = o.association_id WHERE o.id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
    redirect('opportunities.php');
}

$user = current_user();
$existing = null;
if ($user) {
    $check = db()->prepare('SELECT * FROM applications WHERE opportunity_id = ? AND user_id = ?');
    $check->execute([$id, $user['id']]);
    $existing = $check->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $user = require_login();
    if ($user['role'] !== 'volunteer') {
        flash('error', t('no_permission'));
        redirect('opportunity.php?id=' . $id);
    }
    if ($item['status'] !== 'open') {
        flash('error', t('apply_closed'));
        redirect('opportunity.php?id=' . $id);
    }
    $deadline = $item['apply_deadline'] ?? null;
    if ($deadline && strtotime((string) $deadline) < strtotime(date('Y-m-d'))) {
        flash('error', t('reg_deadline_passed'));
        redirect('opportunity.php?id=' . $id);
    }
    if ($existing) {
        flash('error', t('apply_dup'));
        redirect('opportunity.php?id=' . $id);
    }
    db()->prepare('INSERT INTO applications (opportunity_id, user_id, message, status) VALUES (?, ?, ?, "pending")')
        ->execute([$id, $user['id'], trim((string) ($_POST['message'] ?? ''))]);
    flash('success', t('apply_ok'));
    redirect('dashboard/volunteer/applications.php');
}

$takenStmt = db()->prepare("SELECT COUNT(*) FROM applications WHERE opportunity_id = ? AND status IN ('accepted','completed')");
$takenStmt->execute([$id]);
$seats = max(0, (int) $item['volunteers_needed'] - (int) $takenStmt->fetchColumn());
$regStatus = registration_status_label($item, $seats);
$canApply = $item['status'] === 'open' && $seats > 0
    && (!($item['apply_deadline'] ?? null) || strtotime((string) $item['apply_deadline']) >= strtotime(date('Y-m-d')));

$loggedVolunteer = $user && $user['role'] === 'volunteer';
$isFav = $loggedVolunteer ? is_favorite((int) $user['id'], $id) : false;
$oppUrl = absolute_url('opportunity.php?id=' . $id);
$shareMsg = t('share_text') . ' ' . loc($item, 'title') . ' — ' . $oppUrl;
$assocLogo = association_logo_url([
    'logo' => $item['association_logo'] ?? null,
]);

$pageTitle = loc($item, 'title');
$bodyClass = 'page-body';
$pageHeroTitle = loc($item, 'title');
$pageHeroSub = loc($item, 'association_name');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';

$goals = trim(loc($item, 'goals'));
$tasks = trim(loc($item, 'tasks'));
$requirements = trim(loc($item, 'requirements'));
?>
<section class="inner-section">
    <div class="container opp-detail-grid">
        <article class="panel-card opp-detail-card">
            <?php render_flash(); ?>
            <div class="opp-tags">
                <span class="badge badge-<?= e($item['status']) ?>"><?= e(status_label($item['status'])) ?></span>
                <span class="badge badge-open"><?= e(category_label($item['category'])) ?></span>
                <?php if (is_remote_location($item['location'])): ?>
                    <span class="badge badge-completed"><?= e(t('mode_remote')) ?></span>
                <?php endif; ?>
                <span class="badge <?= $canApply ? 'badge-accepted' : 'badge-closed' ?>"><?= e($regStatus) ?></span>
            </div>

            <div class="opp-org-row">
                <?php if ($assocLogo): ?>
                    <img src="<?= e($assocLogo) ?>" alt="<?= e(loc($item, 'association_name')) ?>" class="opp-org-logo">
                <?php else: ?>
                    <div class="opp-org-logo fallback"><i class="fas fa-building"></i></div>
                <?php endif; ?>
                <div>
                    <small><?= e(t('organizer')) ?></small>
                    <a class="opp-assoc" href="<?= e(app_url('association.php?slug=' . urlencode((string) $item['association_slug']))) ?>">
                        <?= e(loc($item, 'association_name')) ?>
                    </a>
                </div>
            </div>

            <h3><?= e(loc($item, 'title')) ?></h3>
            <p class="lead"><?= nl2br(e(loc($item, 'description'))) ?></p>

            <?php if ($goals !== ''): ?>
                <div class="opp-block">
                    <h4><i class="fas fa-bullseye"></i> <?= e(t('opp_goals')) ?></h4>
                    <p><?= nl2br(e($goals)) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($tasks !== ''): ?>
                <div class="opp-block">
                    <h4><i class="fas fa-tasks"></i> <?= e(t('opp_tasks')) ?></h4>
                    <p><?= nl2br(e($tasks)) ?></p>
                </div>
            <?php endif; ?>

            <?php if ($requirements !== ''): ?>
                <div class="opp-block">
                    <h4><i class="fas fa-clipboard-check"></i> <?= e(t('opp_requirements')) ?></h4>
                    <p><?= nl2br(e($requirements)) ?></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($item['skills'])): ?>
                <div class="opp-block">
                    <h4><i class="fas fa-tools"></i> <?= e(t('skills')) ?></h4>
                    <div class="skill-chips">
                        <?php foreach (array_filter(array_map('trim', explode(',', (string) $item['skills']))) as $sk): ?>
                            <span><?= e($sk) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="opp-detail-facts">
                <div>
                    <small><?= e(t('location')) ?></small>
                    <b><i class="fas fa-map-marker-alt"></i> <?= e($item['location']) ?></b>
                </div>
                <div>
                    <small><?= e(t('dates')) ?></small>
                    <b><i class="fas fa-calendar"></i> <?= e(format_date($item['start_date'])) ?> - <?= e(format_date($item['end_date'])) ?></b>
                </div>
                <div>
                    <small><?= e(t('time')) ?></small>
                    <b><i class="fas fa-clock"></i> <?= e(format_time($item['start_time'] ?? null)) ?> - <?= e(format_time($item['end_time'] ?? null)) ?></b>
                </div>
                <div>
                    <small><?= e(t('duration')) ?></small>
                    <b><i class="fas fa-hourglass-half"></i> <?= e(opportunity_duration($item)) ?></b>
                </div>
                <div>
                    <small><?= e(t('hours')) ?></small>
                    <b><i class="fas fa-user-clock"></i> <?= (float) $item['hours_required'] ?></b>
                </div>
                <div>
                    <small><?= e(t('seats')) ?></small>
                    <b><i class="fas fa-users"></i> <?= $seats ?></b>
                </div>
                <div>
                    <small><?= e(t('apply_deadline')) ?></small>
                    <b><i class="fas fa-calendar-check"></i> <?= e(format_date($item['apply_deadline'] ?? null)) ?></b>
                </div>
                <div>
                    <small><?= e(t('reg_status')) ?></small>
                    <b><i class="fas fa-info-circle"></i> <?= e($regStatus) ?></b>
                </div>
            </div>

            <div class="share-bar">
                <button type="button"
                    class="fav-btn<?= $isFav ? ' active' : '' ?>"
                    data-id="<?= $id ?>"
                    data-logged-in="<?= $loggedVolunteer ? '1' : '0' ?>"
                    aria-pressed="<?= $isFav ? 'true' : 'false' ?>"
                    title="<?= e($isFav ? t('remove_favorite') : t('add_favorite')) ?>">
                    <i class="<?= $isFav ? 'fas' : 'far' ?> fa-heart"></i>
                </button>
                <a class="btn btn-secondary" href="https://wa.me/?text=<?= rawurlencode($shareMsg) ?>" target="_blank" rel="noopener">
                    <i class="fab fa-whatsapp"></i> <?= e(t('share_whatsapp')) ?>
                </a>
                <button type="button" class="btn btn-secondary" data-share="copy" data-url="<?= e($oppUrl) ?>">
                    <i class="fas fa-link"></i> <?= e(t('copy_link')) ?>
                </button>
                <?php if (!empty($item['lat']) && !empty($item['lng'])): ?>
                    <a class="btn btn-secondary" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/dir/?api=1&destination=<?= e($item['lat'] . ',' . $item['lng']) ?>">
                        <i class="fas fa-route"></i> <?= e(t('directions')) ?>
                    </a>
                    <a class="btn btn-secondary" href="<?= e(app_url('map.php')) ?>"><i class="fas fa-map"></i> <?= e(t('map_title')) ?></a>
                <?php endif; ?>
            </div>
            <a class="back-link" href="<?= e(app_url('opportunities.php')) ?>"><i class="fas fa-arrow-<?= is_ar() ? 'left' : 'right' ?>"></i> <?= e(t('back')) ?></a>
        </article>
        <aside class="panel-card opp-apply-card">
            <h3><?= e(t('apply_title')) ?></h3>
            <?php if ($existing): ?>
                <div class="alert alert-info"><?= e(t('already_applied')) ?> — <?= e(status_label($existing['status'])) ?></div>
            <?php elseif ($user && $user['role'] === 'volunteer' && $canApply): ?>
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label><?= e(t('motivation')) ?></label>
                        <textarea name="message" required></textarea>
                    </div>
                    <button class="btn btn-gold" type="submit"><?= e(t('send_request')) ?></button>
                </form>
            <?php elseif (!$user): ?>
                <p><?= e(t('login_to_apply')) ?></p>
                <a class="btn btn-primary" href="<?= e(app_url('login.php')) ?>"><?= e(t('login')) ?></a>
            <?php else: ?>
                <div class="alert alert-info"><?= e($regStatus) ?></div>
            <?php endif; ?>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
