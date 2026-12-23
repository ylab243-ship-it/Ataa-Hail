<?php
require_once __DIR__ . '/includes/init.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$stmt = db()->prepare('SELECT * FROM associations WHERE slug = ? AND status = "active" LIMIT 1');
$stmt->execute([$slug]);
$assoc = $stmt->fetch();
if (!$assoc) {
    redirect('associations.php');
}

$opps = db()->prepare('SELECT o.*,
    (SELECT COUNT(*) FROM applications ap WHERE ap.opportunity_id = o.id AND ap.status IN ("accepted","completed")) AS taken
    FROM opportunities o
    WHERE o.association_id = ? AND o.status = "open"
    ORDER BY o.start_date ASC');
$opps->execute([(int) $assoc['id']]);
$items = $opps->fetchAll();

$logo = association_logo_url($assoc);
$pageTitle = loc($assoc, 'name');
$bodyClass = 'page-body';
$pageHeroTitle = loc($assoc, 'name');
$pageHeroSub = loc($assoc, 'field') ?: t('entities_title');
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';
?>
<section class="inner-section">
    <div class="container entity-detail-grid">
        <article class="panel-card entity-detail-card">
            <div class="entity-detail-head">
                <div class="entity-logo-wrap large">
                    <?php if ($logo): ?>
                        <img src="<?= e($logo) ?>" alt="<?= e(loc($assoc, 'name')) ?>" class="entity-logo">
                    <?php else: ?>
                        <div class="entity-logo-fallback"><i class="fas fa-building"></i></div>
                    <?php endif; ?>
                </div>
                <div>
                    <h2><?= e(loc($assoc, 'name')) ?></h2>
                    <p class="entity-field"><i class="fas fa-briefcase"></i> <?= e(loc($assoc, 'field') ?: '-') ?></p>
                </div>
            </div>
            <h3><?= e(t('entity_about')) ?></h3>
            <p class="lead"><?= nl2br(e(loc($assoc, 'description'))) ?></p>
            <div class="opp-detail-facts">
                <div>
                    <small><?= e(t('entity_field')) ?></small>
                    <b><i class="fas fa-briefcase"></i> <?= e(loc($assoc, 'field') ?: '-') ?></b>
                </div>
                <div>
                    <small><?= e(t('entity_location')) ?></small>
                    <b><i class="fas fa-map-marker-alt"></i> <?= e(loc($assoc, 'address') ?: ($assoc['city'] ?? '-')) ?></b>
                </div>
                <div>
                    <small><?= e(t('city')) ?></small>
                    <b><i class="fas fa-city"></i> <?= e($assoc['city'] ?: '-') ?></b>
                </div>
                <div>
                    <small><?= e(t('open_opps')) ?></small>
                    <b><i class="fas fa-hands-helping"></i> <?= count($items) ?></b>
                </div>
            </div>
            <?php if (!empty($assoc['email']) || !empty($assoc['phone'])): ?>
                <div class="entity-contact">
                    <?php if (!empty($assoc['email'])): ?>
                        <span><i class="fas fa-envelope"></i> <?= e($assoc['email']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($assoc['phone'])): ?>
                        <span><i class="fas fa-phone"></i> <?= e($assoc['phone']) ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <a class="back-link" href="<?= e(app_url('associations.php')) ?>"><i class="fas fa-arrow-<?= is_ar() ? 'left' : 'right' ?>"></i> <?= e(t('back')) ?></a>
        </article>

        <aside class="panel-card">
            <h3><?= e(t('entity_opps')) ?></h3>
            <?php if (!$items): ?>
                <div class="table-empty"><i class="fas fa-inbox"></i><?= e(t('no_opps')) ?></div>
            <?php else: ?>
                <div class="entity-opp-list">
                    <?php foreach ($items as $item): ?>
                        <?php $seats = max(0, (int) $item['volunteers_needed'] - (int) $item['taken']); ?>
                        <a class="entity-opp-item" href="<?= e(app_url('opportunity.php?id=' . $item['id'])) ?>">
                            <strong><?= e(loc($item, 'title')) ?></strong>
                            <span><i class="fas fa-map-marker-alt"></i> <?= e($item['location']) ?></span>
                            <span><i class="fas fa-calendar"></i> <?= e(format_date($item['start_date'])) ?></span>
                            <span><i class="fas fa-users"></i> <?= $seats ?> <?= e(t('seats')) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
