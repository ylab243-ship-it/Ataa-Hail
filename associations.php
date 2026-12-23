<?php
require_once __DIR__ . '/includes/init.php';

$stmt = db()->query('SELECT a.*,
    (SELECT COUNT(*) FROM opportunities o WHERE o.association_id = a.id AND o.status = "open") AS open_opps
    FROM associations a
    WHERE a.status = "active"
    ORDER BY a.name_ar ASC');
$items = $stmt->fetchAll();

$pageTitle = t('entities_title');
$bodyClass = 'page-body';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero opps-hero">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
        <div class="page-hero-copy">
            <span class="hero-badge"><i class="fas fa-building"></i> <?= e(t('site_tagline')) ?></span>
            <h1><?= e(t('entities_title')) ?></h1>
            <p class="page-hero-sub"><?= e(t('entities_sub')) ?></p>
        </div>
        <div class="opps-hero-count">
            <strong><?= count($items) ?></strong>
            <span><?= e(t('entities_count')) ?></span>
        </div>
    </div>
</section>

<section class="inner-section">
    <div class="container">
        <?php if (!$items): ?>
            <div class="opps-empty">
                <i class="fas fa-building"></i>
                <h3><?= e(t('no_entities')) ?></h3>
            </div>
        <?php else: ?>
            <div class="entity-grid">
                <?php foreach ($items as $item): ?>
                    <?php $logo = association_logo_url($item); ?>
                    <article class="entity-card">
                        <div class="entity-logo-wrap">
                            <?php if ($logo): ?>
                                <img src="<?= e($logo) ?>" alt="<?= e(loc($item, 'name')) ?>" class="entity-logo">
                            <?php else: ?>
                                <div class="entity-logo-fallback"><i class="fas fa-building"></i></div>
                            <?php endif; ?>
                        </div>
                        <div class="entity-body">
                            <h3><?= e(loc($item, 'name')) ?></h3>
                            <p class="entity-field"><i class="fas fa-briefcase"></i> <?= e(loc($item, 'field') ?: t('cat_community')) ?></p>
                            <p><?= e(function_exists('mb_substr') ? mb_substr(loc($item, 'description'), 0, 140) : substr(loc($item, 'description'), 0, 140)) ?>...</p>
                            <div class="entity-meta">
                                <span><i class="fas fa-map-marker-alt"></i> <?= e(loc($item, 'address') ?: ($item['city'] ?? t('hail_sa'))) ?></span>
                                <span><i class="fas fa-briefcase"></i> <?= (int) $item['open_opps'] ?> <?= e(t('open_opps')) ?></span>
                            </div>
                            <a class="btn btn-gold btn-sm" href="<?= e(app_url('association.php?slug=' . urlencode($item['slug']))) ?>"><?= e(t('view_entity')) ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
