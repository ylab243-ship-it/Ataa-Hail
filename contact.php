<?php
require_once __DIR__ . '/includes/init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    if ($name === '' || $email === '' || $message === '') {
        flash('error', t('fill_required'));
    } else {
        db()->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?,?,?,?)')
            ->execute([$name, $email, $subject, $message]);
        flash('success', t('contact_ok'));
        redirect('contact.php');
    }
}

$pageTitle = t('contact_title');
$bodyClass = 'auth-body';
$hideFooter = true;
require __DIR__ . '/includes/header.php';
?>
<section class="split-auth">
    <div class="split-form">
        <div class="split-form-inner">
            <h1><?= e(t('contact_title')) ?></h1>
            <p class="auth-lead"><?= e(t('contact_sub')) ?></p>
            <?php render_flash(); ?>
            <form method="post">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="form-group"><label><?= e(t('your_name')) ?></label><input name="name" required></div>
                    <div class="form-group"><label><?= e(t('email')) ?></label><input type="email" name="email" required></div>
                    <div class="form-group full"><label><?= e(t('subject')) ?></label><input name="subject"></div>
                    <div class="form-group full"><label><?= e(t('message')) ?></label><textarea name="message" required></textarea></div>
                </div>
                <button class="btn btn-primary" type="submit"><?= e(t('send')) ?></button>
            </form>
        </div>
    </div>
    <?php require __DIR__ . '/includes/auth-visual.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
