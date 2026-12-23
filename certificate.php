<?php
require_once __DIR__ . '/includes/init.php';

$code = strtoupper(trim((string) ($_GET['code'] ?? '')));
$stmt = db()->prepare('SELECT c.*, o.title_ar, o.title_en, a.name_ar AS association_name_ar, a.name_en AS association_name_en
    FROM certificates c
    JOIN opportunities o ON o.id = c.opportunity_id
    JOIN associations a ON a.id = o.association_id
    WHERE c.certificate_code = ?');
$stmt->execute([$code]);
$cert = $stmt->fetch();
if (!$cert) {
    flash('error', t('cert_invalid'));
    redirect('verify.php');
}

$pageTitle = t('cert_doc_title');
$bodyClass = 'cert-page';
$hideFooter = true;
$year = date('Y', strtotime((string) $cert['issued_at']));
require __DIR__ . '/includes/header.php';
?>
<section class="cert-stage">
    <div class="container no-print cert-toolbar">
        <?php render_flash(); ?>
        <button class="btn btn-gold" type="button" onclick="window.print()"><i class="fas fa-print"></i> <?= e(t('print_cert')) ?></button>
        <a class="btn btn-secondary" href="<?= e(app_url('verify.php?code=' . $cert['certificate_code'])) ?>"><?= e(t('verify_title')) ?></a>
        <a class="btn btn-secondary" href="<?= e(app_url('index.php')) ?>"><?= e(t('nav_home')) ?></a>
    </div>

    <article class="sheet-cert">
        <svg class="sheet-ribbon sheet-ribbon-tl" viewBox="0 0 520 280" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 0 H520 C390 18 250 55 0 280 Z" fill="#143528"/>
            <path d="M520 0 C390 18 250 55 0 280" fill="none" stroke="#c49a5a" stroke-width="16"/>
        </svg>
        <svg class="sheet-ribbon sheet-ribbon-br" viewBox="0 0 520 280" preserveAspectRatio="none" aria-hidden="true">
            <path d="M520 280 H0 C130 262 270 225 520 0 Z" fill="#143528"/>
            <path d="M0 280 C130 262 270 225 520 0" fill="none" stroke="#c49a5a" stroke-width="16"/>
        </svg>

        <header class="sheet-top">
            <div class="sheet-org sheet-kingdom">
                <strong><?= e(t('cert_kingdom')) ?></strong>
                <span><?= e(t('cert_region')) ?></span>
            </div>
            <div class="sheet-org sheet-brand">
                <span><?= e(t('site_name')) ?></span>
            </div>
        </header>

        <div class="sheet-title-row">
            <div class="sheet-emblem"><?= brand_logo('sheet-emblem-img') ?></div>
            <h1 class="sheet-diwani">شكر وتقدير</h1>
            <div class="sheet-seal" aria-hidden="true">
                <span class="sheet-seal-ribbon a"></span>
                <span class="sheet-seal-ribbon b"></span>
                <span class="sheet-seal-face"><i class="fas fa-award"></i></span>
            </div>
        </div>

        <p class="sheet-lead"><?= e(t('cert_present')) ?></p>
        <p class="sheet-recipient"><?= e($cert['volunteer_name']) ?></p>

        <p class="sheet-body">
            <?= e(t('cert_body_1')) ?><br>
            <?= e(t('cert_body_2')) ?>
            <strong> «<?= e(loc($cert, 'title')) ?>» </strong>
            <?= e(t('cert_hours')) ?>
            <strong><?= (float) $cert['hours'] ?></strong>.<br>
            <?= e(t('cert_body_3')) ?>
        </p>

        <div class="sheet-signs">
            <div class="sheet-sign">
                <span><?= e(t('cert_date')) ?></span>
                <i></i>
                <small><?= e(format_date($cert['issued_at'])) ?></small>
            </div>
            <div class="sheet-sign">
                <span><?= e(t('cert_sign_label')) ?></span>
                <i></i>
                <small><?= e(loc($cert, 'association_name')) ?></small>
            </div>
        </div>

        <p class="sheet-year"><?= e(t('cert_year_line')) ?> <?= e($year) ?></p>
        <p class="sheet-code"><?= e(t('cert_serial')) ?>: <?= e($cert['certificate_code']) ?></p>
    </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
