<?php
require_once __DIR__ . '/includes/init.php';

$code = strtoupper(trim((string) ($_GET['code'] ?? '')));
$cert = null;
if ($code !== '') {
    $stmt = db()->prepare('SELECT c.*, o.title_ar, o.title_en, a.name_ar AS association_name_ar, a.name_en AS association_name_en
        FROM certificates c
        JOIN opportunities o ON o.id = c.opportunity_id
        JOIN associations a ON a.id = o.association_id
        WHERE c.certificate_code = ?');
    $stmt->execute([$code]);
    $cert = $stmt->fetch();
}

$pageTitle = t('verify_title');
$bodyClass = 'auth-body';
$hideFooter = true;
require __DIR__ . '/includes/header.php';
?>
<section class="split-auth">
    <div class="split-form">
        <div class="split-form-inner">
            <h1><?= e(t('verify_title')) ?></h1>
            <p class="auth-lead"><?= e(t('verify_sub')) ?></p>
            <form method="get" class="form-grid">
                <div class="form-group">
                    <label><?= e(t('cert_code')) ?></label>
                    <div class="input-icon">
                        <i class="fas fa-barcode"></i>
                        <input name="code" value="<?= e($code) ?>" required>
                    </div>
                </div>
                <div class="form-group" style="display:flex;align-items:end;">
                    <button class="btn btn-primary" type="submit" style="width:100%;"><?= e(t('verify')) ?></button>
                </div>
            </form>
            <?php if ($code !== '' && !$cert): ?>
                <div class="alert alert-error" style="margin-top:1rem;"><?= e(t('cert_invalid')) ?></div>
            <?php elseif ($cert): ?>
                <div class="alert alert-success" style="margin-top:1rem;"><?= e(t('cert_valid')) ?></div>
                <div class="verify-result">
                    <div>
                        <strong><?= e($cert['volunteer_name']) ?></strong>
                        <p><?= e(loc($cert, 'title')) ?></p>
                        <div class="verify-facts">
                            <span><i class="fas fa-building"></i> <?= e(loc($cert, 'association_name')) ?></span>
                            <span><i class="fas fa-clock"></i> <?= (float) $cert['hours'] ?> <?= e(t('hours')) ?></span>
                        </div>
                    </div>
                    <a class="btn btn-gold" href="<?= e(app_url('certificate.php?code=' . $cert['certificate_code'])) ?>"><?= e(t('view_cert')) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php require __DIR__ . '/includes/auth-visual.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
