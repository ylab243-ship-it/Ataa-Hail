<?php
require_once __DIR__ . '/includes/init.php';
$stats = public_stats();
$pageTitle = t('site_tagline');
require __DIR__ . '/includes/header.php';
?>
<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="container hero-container">
        <div class="hero-content" data-aos="fade-<?= is_ar() ? 'left' : 'right' ?>" data-aos-duration="1000">
            <span class="hero-badge"><i class="fas fa-star"></i> <?= e(t('hero_badge')) ?></span>
            <h1 class="hero-title"><?= e(t('hero_title_1')) ?> <span><?= e(t('hero_title_2')) ?></span> <?= e(t('hero_title_3')) ?></h1>
            <p class="hero-description"><?= e(t('hero_desc')) ?></p>
            <div class="hero-buttons">
                <a href="<?= e(app_url('register.php?type=volunteer')) ?>" class="btn btn-gold"><i class="fas fa-user-plus"></i> <?= e(t('join_volunteer')) ?></a>
                <a href="<?= e(app_url('register.php?type=association')) ?>" class="btn btn-outline-white"><i class="fas fa-building"></i> <?= e(t('join_assoc')) ?></a>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">+<span><?= (int) $stats['volunteers'] ?></span></span>
                    <span class="stat-label"><?= e(t('stat_volunteers')) ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">+<span><?= (int) $stats['opportunities'] ?></span></span>
                    <span class="stat-label"><?= e(t('stat_opps')) ?></span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">+<span><?= (int) $stats['associations'] ?></span></span>
                    <span class="stat-label"><?= e(t('stat_assocs')) ?></span>
                </div>
            </div>
        </div>
        <div class="hero-highlights">
            <div class="floating-card card-1">
                <div class="floating-icon"><i class="fas fa-certificate"></i></div>
                <div class="floating-text">
                    <h4><?= e(t('float_cert_title')) ?></h4>
                    <p><?= e(t('float_cert_desc')) ?></p>
                </div>
            </div>
            <div class="floating-card card-2">
                <div class="floating-icon"><i class="fas fa-clock"></i></div>
                <div class="floating-text">
                    <h4><?= e(t('float_hours_title')) ?></h4>
                    <p><?= e(t('float_hours_desc')) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$partnerAssocs = db()->query('SELECT id, name_ar, name_en, slug, logo, field_ar, field_en
    FROM associations WHERE status = "active" ORDER BY id ASC LIMIT 8')->fetchAll();
?>
<section class="partners" id="partners">
    <div class="container">
        <div class="partners-head" data-aos="fade-up">
            <h2><?= e(t('entities_title')) ?></h2>
            <a href="<?= e(app_url('associations.php')) ?>"><?= e(t('view_entity')) ?> <i class="fas fa-arrow-<?= is_ar() ? 'left' : 'right' ?>"></i></a>
        </div>
        <div class="partners-container partners-logos" data-aos="fade-up">
            <?php foreach ($partnerAssocs as $partner): ?>
                <?php $pLogo = association_logo_url($partner); ?>
                <a class="partner-logo partner-card" href="<?= e(app_url('association.php?slug=' . urlencode($partner['slug']))) ?>">
                    <?php if ($pLogo): ?>
                        <img src="<?= e($pLogo) ?>" alt="<?= e(loc($partner, 'name')) ?>">
                    <?php else: ?>
                        <i class="fas fa-building"></i>
                    <?php endif; ?>
                    <span><?= e(loc($partner, 'name')) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="features section-padding" id="features">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title"><?= e(t('why_title')) ?></h2>
            <p class="section-subtitle"><?= e(t('why_sub')) ?></p>
        </div>
        <div class="grid-3">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon-wrapper"><i class="fas fa-certificate"></i></div>
                <h3 class="feature-title"><?= e(t('feat1_title')) ?></h3>
                <p class="feature-desc"><?= e(t('feat1_desc')) ?></p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon-wrapper"><i class="fas fa-building"></i></div>
                <h3 class="feature-title"><?= e(t('feat2_title')) ?></h3>
                <p class="feature-desc"><?= e(t('feat2_desc')) ?></p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon-wrapper"><i class="fas fa-chart-pie"></i></div>
                <h3 class="feature-title"><?= e(t('feat3_title')) ?></h3>
                <p class="feature-desc"><?= e(t('feat3_desc')) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="how-it-works section-padding" id="how-it-works">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title"><?= e(t('how_title')) ?></h2>
            <p class="section-subtitle"><?= e(t('how_sub')) ?></p>
        </div>
        <div class="steps-container">
            <div class="step-item" data-aos="fade-up" data-aos-delay="100">
                <div class="step-number">1</div>
                <h3 class="step-title"><?= e(t('step1_title')) ?></h3>
                <p class="step-desc"><?= e(t('step1_desc')) ?></p>
            </div>
            <div class="step-item" data-aos="fade-up" data-aos-delay="200">
                <div class="step-number">2</div>
                <h3 class="step-title"><?= e(t('step2_title')) ?></h3>
                <p class="step-desc"><?= e(t('step2_desc')) ?></p>
            </div>
            <div class="step-item" data-aos="fade-up" data-aos-delay="300">
                <div class="step-number">3</div>
                <h3 class="step-title"><?= e(t('step3_title')) ?></h3>
                <p class="step-desc"><?= e(t('step3_desc')) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="association-section section-padding" id="associations">
    <div class="container assoc-container">
        <div class="assoc-content" data-aos="fade-<?= is_ar() ? 'left' : 'right' ?>" data-aos-duration="1000">
            <h2><?= e(t('assoc_title')) ?></h2>
            <p><?= e(t('assoc_desc')) ?></p>
            <ul class="assoc-list">
                <li><i class="fas fa-check-circle"></i> <?= e(t('assoc_li1')) ?></li>
                <li><i class="fas fa-check-circle"></i> <?= e(t('assoc_li2')) ?></li>
                <li><i class="fas fa-check-circle"></i> <?= e(t('assoc_li3')) ?></li>
                <li><i class="fas fa-check-circle"></i> <?= e(t('assoc_li4')) ?></li>
                <li><i class="fas fa-check-circle"></i> <?= e(t('assoc_li5')) ?></li>
            </ul>
            <a href="<?= e(app_url('register.php?type=association')) ?>" class="btn btn-gold"><?= e(t('assoc_cta')) ?></a>
        </div>
        <div class="dashboard-preview" data-aos="fade-<?= is_ar() ? 'right' : 'left' ?>" data-aos-duration="1000">
            <div class="dash-header">
                <h3><?= e(t('dash_preview')) ?></h3>
                <span><?= e(t('active')) ?></span>
            </div>
            <div class="dash-stats">
                <div class="dash-stat-box"><h4><?= (int) $stats['opportunities'] ?></h4><p><?= e(t('open_opps')) ?></p></div>
                <div class="dash-stat-box"><h4><?= (int) $stats['volunteers'] ?></h4><p><?= e(t('pending_apps')) ?></p></div>
                <div class="dash-stat-box"><h4><?= (int) $stats['hours'] ?></h4><p><?= e(t('logged_hours')) ?></p></div>
                <div class="dash-stat-box"><h4><?= (int) $stats['certificates'] ?></h4><p><?= e(t('issued_certs')) ?></p></div>
            </div>
            <div class="dash-activity">
                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-user-check"></i></div>
                    <div class="activity-info"><h5><?= e(t('act1')) ?></h5><span><?= e(t('act1_time')) ?></span></div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-clock"></i></div>
                    <div class="activity-info"><h5><?= e(t('act2')) ?></h5><span><?= e(t('act2_time')) ?></span></div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-certificate"></i></div>
                    <div class="activity-info"><h5><?= e(t('act3')) ?></h5><span><?= e(t('act3_time')) ?></span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="certificates section-padding" id="certificates">
    <div class="container cert-container">
        <div class="cert-content" data-aos="fade-up">
            <h2><?= e(t('cert_title')) ?></h2>
            <p><?= e(t('cert_desc')) ?></p>
            <div class="cert-features">
                <div class="cert-feature"><i class="fas fa-user-tag"></i><span><?= e(t('cert_f1')) ?></span></div>
                <div class="cert-feature"><i class="fas fa-clock"></i><span><?= e(t('cert_f2')) ?></span></div>
                <div class="cert-feature"><i class="fas fa-qrcode"></i><span><?= e(t('cert_f3')) ?></span></div>
                <div class="cert-feature"><i class="fas fa-download"></i><span><?= e(t('cert_f4')) ?></span></div>
            </div>
        </div>
        <div class="cert-image" data-aos="zoom-in">
            <div class="certificate-mockup">
                <?= brand_logo('brand-logo-mock') ?>
                <div class="mock-title"><?= e(t('cert_heading')) ?></div>
                <div class="mock-text"><?= e(t('cert_sample')) ?></div>
                <div class="cert-seal"><i class="fas fa-award"></i></div>
            </div>
        </div>
    </div>
</section>

<section class="faq-section section-padding" id="faq">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <h2 class="section-title"><?= e(t('faq_title')) ?></h2>
            <p class="section-subtitle"><?= e(t('faq_sub')) ?></p>
        </div>
        <div class="faq-container" data-aos="fade-up">
            <?php foreach ([1, 2, 3, 4] as $i): ?>
            <div class="faq-item">
                <button class="faq-question" type="button"><?= e(t('faq' . $i . '_q')) ?> <i class="fas fa-chevron-down"></i></button>
                <div class="faq-answer"><p><?= e(t('faq' . $i . '_a')) ?></p></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
