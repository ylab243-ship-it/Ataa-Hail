<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/includes/installer.php';

$installed = db_ready();
$error = '';
$done = false;
$isCli = PHP_SAPI === 'cli';

if ((!$installed) && ($isCli || $_SERVER['REQUEST_METHOD'] === 'POST')) {
    if (!$isCli) {
        verify_csrf();
    }
    try {
        install_ataa_hail();
        $done = true;
        $installed = true;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if ($isCli) {
    if ($error) {
        fwrite(STDERR, $error . PHP_EOL);
        exit(1);
    }
    echo ($done ? 'Installed successfully.' : 'Already installed.') . PHP_EOL;
    echo "Admin: admin@ataa-hail.sa / Admin@123" . PHP_EOL;
    echo "Daleel: daleel@ataa-hail.sa / Daleel@123" . PHP_EOL;
    echo "Volunteer: volunteer@ataa-hail.sa / Volunteer@123" . PHP_EOL;
    exit(0);
}

$pageTitle = t('install_title');
$bodyClass = 'auth-body';
$hideFooter = true;
require __DIR__ . '/includes/header.php';
?>
<section class="split-auth">
    <div class="split-form">
        <div class="split-form-inner">
            <h1><?= e(t('install_title')) ?></h1>
            <p class="auth-lead"><?= e(t('site_desc')) ?></p>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= e($error) ?></div>
            <?php endif; ?>
            <?php if ($installed): ?>
                <div class="alert alert-success"><?= e($done ? t('install_ok') : t('already_installed')) ?></div>
                <div class="demo-row">
                    <span><?= e(t('demo_accounts')) ?>:</span>
                    <code>admin@ataa-hail.sa</code>
                    <code>daleel@ataa-hail.sa</code>
                    <code>volunteer@ataa-hail.sa</code>
                </div>
                <a class="btn btn-primary" href="<?= e(app_url('index.php')) ?>"><?= e(t('go_home')) ?></a>
            <?php else: ?>
                <p><?= is_ar() ? 'سيتم إنشاء قاعدة البيانات والجداول وحساب جمعية دليل للعمل الحر تلقائياً.' : 'This will create the database, tables, and the Daleel association account automatically.' ?></p>
                <form method="post">
                    <?= csrf_field() ?>
                    <button class="btn btn-primary" type="submit"><?= e(t('install_now')) ?></button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <?php require __DIR__ . '/includes/auth-visual.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
