<?php
require_once __DIR__ . '/includes/init.php';

$q = trim((string) ($_GET['q'] ?? ''));
$cat = trim((string) ($_GET['category'] ?? ''));
$location = trim((string) ($_GET['location'] ?? ''));
$from = trim((string) ($_GET['from'] ?? ''));
$to = trim((string) ($_GET['to'] ?? ''));
$mode = trim((string) ($_GET['mode'] ?? 'all'));
$skill = trim((string) ($_GET['skill'] ?? ''));
$openOnly = isset($_GET['open_only']) && (string) $_GET['open_only'] === '1';

if (!in_array($mode, ['all', 'onsite', 'remote'], true)) {
    $mode = 'all';
}
if ($from !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $from = '';
}
if ($to !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $to = '';
}

$sql = 'SELECT o.*, a.name_ar AS association_name_ar, a.name_en AS association_name_en,
        (SELECT COUNT(*) FROM applications ap WHERE ap.opportunity_id = o.id AND ap.status IN ("accepted","completed")) AS taken
        FROM opportunities o
        JOIN associations a ON a.id = o.association_id
        WHERE o.status = "open"';
$params = [];

if ($q !== '') {
    $sql .= ' AND (o.title_ar LIKE ? OR o.title_en LIKE ? OR o.description_ar LIKE ? OR o.description_en LIKE ? OR o.location LIKE ? OR o.skills LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like, $like);
}
if ($skill !== '') {
    $sql .= ' AND o.skills LIKE ?';
    $params[] = '%' . $skill . '%';
}
if ($cat !== '') {
    $sql .= ' AND o.category = ?';
    $params[] = $cat;
}
if ($location !== '') {
    $sql .= ' AND o.location LIKE ?';
    $params[] = '%' . $location . '%';
}
if ($from !== '') {
    $sql .= ' AND o.start_date >= ?';
    $params[] = $from;
}
if ($to !== '') {
    $sql .= ' AND o.start_date <= ?';
    $params[] = $to;
}
if ($mode === 'remote') {
    $sql .= ' AND (
        o.location LIKE ? OR o.location LIKE ? OR o.location LIKE ? OR o.location LIKE ?
        OR o.location LIKE ? OR o.location LIKE ?
    )';
    array_push($params, '%عن بُعد%', '%عن بعد%', '%remote%', '%online%', '%أونلاين%', '%اونلاين%');
} elseif ($mode === 'onsite') {
    $sql .= ' AND NOT (
        o.location LIKE ? OR o.location LIKE ? OR o.location LIKE ? OR o.location LIKE ?
        OR o.location LIKE ? OR o.location LIKE ?
    )';
    array_push($params, '%عن بُعد%', '%عن بعد%', '%remote%', '%online%', '%أونلاين%', '%اونلاين%');
}
if ($openOnly) {
    $sql .= ' AND o.volunteers_needed > (
        SELECT COUNT(*) FROM applications ap
        WHERE ap.opportunity_id = o.id AND ap.status IN ("accepted","completed")
    )';
}

$sql .= ' ORDER BY o.start_date ASC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

$categories = [
    'education' => 'fa-graduation-cap',
    'environment' => 'fa-leaf',
    'health' => 'fa-heartbeat',
    'events' => 'fa-calendar-star',
    'digital' => 'fa-laptop',
    'community' => 'fa-hands-helping',
];

$user = current_user();
$favIds = ($user && $user['role'] === 'volunteer')
    ? favorite_ids_for_user((int) $user['id'])
    : [];
$loggedVolunteer = $user && $user['role'] === 'volunteer';

$pageTitle = t('opps_title');
$bodyClass = 'page-body opps-page';
require __DIR__ . '/includes/header.php';

$baseQuery = array_filter([
    'q' => $q !== '' ? $q : null,
    'location' => $location !== '' ? $location : null,
    'skill' => $skill !== '' ? $skill : null,
    'from' => $from !== '' ? $from : null,
    'to' => $to !== '' ? $to : null,
    'mode' => $mode !== 'all' ? $mode : null,
    'open_only' => $openOnly ? '1' : null,
], static fn($v) => $v !== null);
$hasFilters = $q !== '' || $cat !== '' || $location !== '' || $skill !== '' || $from !== '' || $to !== '' || $mode !== 'all' || $openOnly;
?>
<section class="page-hero opps-hero">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
        <div class="page-hero-copy">
            <span class="hero-badge"><i class="fas fa-hands-helping"></i> <?= e(t('site_tagline')) ?></span>
            <h1><?= e(t('opps_title')) ?></h1>
            <p class="page-hero-sub"><?= e(t('opps_sub')) ?></p>
        </div>
        <div class="opps-hero-count">
            <strong><?= count($items) ?></strong>
            <span><?= e(t('opps_now')) ?></span>
        </div>
    </div>
</section>

<section class="inner-section">
    <div class="container">
        <form class="opps-filters" id="oppsFilters" method="get">
            <?php if ($cat !== ''): ?>
                <input type="hidden" name="category" value="<?= e($cat) ?>">
            <?php endif; ?>
            <div class="field opps-search">
                <label for="oppQ"><?= e(t('search')) ?></label>
                <i class="fas fa-search"></i>
                <input id="oppQ" type="text" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('search')) ?>">
            </div>
            <div class="field">
                <label for="oppLocation"><?= e(t('filter_location')) ?></label>
                <input id="oppLocation" type="text" name="location" value="<?= e($location) ?>" placeholder="<?= e(t('city')) ?>">
            </div>
            <div class="field">
                <label for="oppSkill"><?= e(t('skills')) ?></label>
                <input id="oppSkill" type="text" name="skill" value="<?= e($skill) ?>" placeholder="<?= e(t('skills_placeholder')) ?>">
            </div>
            <div class="field">
                <label for="oppFrom"><?= e(t('filter_from')) ?></label>
                <input id="oppFrom" type="date" name="from" value="<?= e($from) ?>" data-auto-submit>
            </div>
            <div class="field">
                <label for="oppTo"><?= e(t('filter_to')) ?></label>
                <input id="oppTo" type="date" name="to" value="<?= e($to) ?>" data-auto-submit>
            </div>
            <div class="field">
                <label for="oppMode"><?= e(t('filter_mode')) ?></label>
                <select id="oppMode" name="mode" data-auto-submit>
                    <option value="all" <?= $mode === 'all' ? 'selected' : '' ?>><?= e(t('mode_all')) ?></option>
                    <option value="onsite" <?= $mode === 'onsite' ? 'selected' : '' ?>><?= e(t('mode_onsite')) ?></option>
                    <option value="remote" <?= $mode === 'remote' ? 'selected' : '' ?>><?= e(t('mode_remote')) ?></option>
                </select>
            </div>
            <div class="opps-filter-actions">
                <label class="check-inline">
                    <input type="checkbox" name="open_only" value="1" <?= $openOnly ? 'checked' : '' ?> data-auto-submit>
                    <?= e(t('open_seats_only')) ?>
                </label>
                <button class="btn btn-primary" type="submit"><i class="fas fa-filter"></i> <?= e(t('filter')) ?></button>
                <?php if ($hasFilters): ?>
                    <a class="btn btn-secondary" href="<?= e(app_url('opportunities.php')) ?>"><?= e(t('clear')) ?></a>
                <?php endif; ?>
            </div>
        </form>

        <div class="opps-mode-chips">
            <?php
            $modes = [
                'all' => t('mode_all'),
                'onsite' => t('mode_onsite'),
                'remote' => t('mode_remote'),
            ];
            foreach ($modes as $m => $label):
                $chipQuery = $baseQuery;
                if ($m === 'all') {
                    unset($chipQuery['mode']);
                } else {
                    $chipQuery['mode'] = $m;
                }
                if ($cat !== '') {
                    $chipQuery['category'] = $cat;
                }
                $href = app_url('opportunities.php' . ($chipQuery ? '?' . http_build_query($chipQuery) : ''));
            ?>
                <a class="opps-chip<?= $mode === $m ? ' active' : '' ?>" href="<?= e($href) ?>">
                    <i class="fas <?= $m === 'remote' ? 'fa-laptop-house' : ($m === 'onsite' ? 'fa-map-marker-alt' : 'fa-layer-group') ?>"></i>
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="opps-cats">
            <a class="opps-chip<?= $cat === '' ? ' active' : '' ?>" href="<?= e(app_url('opportunities.php' . ($baseQuery ? '?' . http_build_query($baseQuery) : ''))) ?>"><?= e(t('all_categories')) ?></a>
            <?php foreach ($categories as $c => $icon): ?>
                <?php
                $chipQuery = $baseQuery;
                $chipQuery['category'] = $c;
                ?>
                <a class="opps-chip<?= $cat === $c ? ' active' : '' ?>" href="<?= e(app_url('opportunities.php?' . http_build_query($chipQuery))) ?>">
                    <i class="fas <?= e($icon) ?>"></i> <?= e(category_label($c)) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!$items): ?>
            <div class="opps-empty">
                <i class="fas fa-search"></i>
                <h3><?= e(t('no_opps')) ?></h3>
                <a class="btn btn-secondary" href="<?= e(app_url('opportunities.php')) ?>"><?= e(t('all_categories')) ?></a>
            </div>
        <?php else: ?>
            <div class="opp-list">
                <?php foreach ($items as $item): ?>
                    <?php
                    $seats = max(0, (int) $item['volunteers_needed'] - (int) $item['taken']);
                    $icon = $categories[$item['category']] ?? 'fa-heart';
                    $isFav = in_array((int) $item['id'], $favIds, true);
                    $oppUrl = absolute_url('opportunity.php?id=' . $item['id']);
                    $shareMsg = t('share_text') . ' ' . loc($item, 'title') . ' — ' . $oppUrl;
                    ?>
                    <article class="opp-card opp-card-row">
                        <div class="opp-icon cat-<?= e($item['category']) ?>"><i class="fas <?= e($icon) ?>"></i></div>
                        <div class="opp-main">
                            <div class="opp-tags">
                                <span class="badge badge-open"><?= e(category_label($item['category'])) ?></span>
                                <?php if (is_remote_location($item['location'])): ?>
                                    <span class="badge badge-completed"><?= e(t('mode_remote')) ?></span>
                                <?php endif; ?>
                                <span class="opp-assoc"><i class="fas fa-building"></i> <?= e(loc($item, 'association_name')) ?></span>
                            </div>
                            <h3><?= e(loc($item, 'title')) ?></h3>
                            <p><?= e(function_exists('mb_substr') ? mb_substr(loc($item, 'description'), 0, 150) : substr(loc($item, 'description'), 0, 150)) ?>...</p>
                        </div>
                        <div class="opp-facts">
                            <div>
                                <i class="fas fa-map-marker-alt"></i>
                                <small><?= e(t('location')) ?></small>
                                <b><?= e($item['location']) ?></b>
                            </div>
                            <div>
                                <i class="fas fa-clock"></i>
                                <small><?= e(t('hours')) ?></small>
                                <b><?= (float) $item['hours_required'] ?></b>
                            </div>
                            <div>
                                <i class="fas fa-users"></i>
                                <small><?= e(t('seats')) ?></small>
                                <b><?= $seats ?></b>
                            </div>
                            <div>
                                <i class="fas fa-calendar"></i>
                                <small><?= e(t('dates')) ?></small>
                                <b><?= e(format_date($item['start_date'])) ?></b>
                            </div>
                        </div>
                        <div class="opp-card-tools">
                            <button type="button"
                                class="fav-btn<?= $isFav ? ' active' : '' ?>"
                                data-id="<?= (int) $item['id'] ?>"
                                data-logged-in="<?= $loggedVolunteer ? '1' : '0' ?>"
                                aria-pressed="<?= $isFav ? 'true' : 'false' ?>"
                                title="<?= e($isFav ? t('remove_favorite') : t('add_favorite')) ?>">
                                <i class="<?= $isFav ? 'fas' : 'far' ?> fa-heart"></i>
                            </button>
                            <a class="share-btn" href="https://wa.me/?text=<?= rawurlencode($shareMsg) ?>" target="_blank" rel="noopener" title="<?= e(t('share_whatsapp')) ?>">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <button type="button" class="share-btn" data-share="copy" data-url="<?= e($oppUrl) ?>" title="<?= e(t('copy_link')) ?>">
                                <i class="fas fa-link"></i>
                            </button>
                            <a class="btn btn-gold" href="<?= e(app_url('opportunity.php?id=' . $item['id'])) ?>"><?= e(t('details')) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
