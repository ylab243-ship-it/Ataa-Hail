<section class="page-hero">
    <div class="page-hero-overlay"></div>
    <div class="container page-hero-inner">
        <div class="page-hero-copy">
            <span class="hero-badge"><?= e(t('site_tagline')) ?></span>
            <h1><?= e($pageHeroTitle ?? $pageTitle) ?></h1>
        </div>
        <?php if (!empty($pageHeroSub)): ?>
            <p class="page-hero-sub"><?= e($pageHeroSub) ?></p>
        <?php endif; ?>
    </div>
</section>
