<?php
require_once __DIR__ . '/includes/init.php';

if (current_user()) {
    redirect(dashboard_home());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($password, $user['password'])) {
        flash('error', t('invalid_login'));
    } elseif ($user['status'] !== 'active') {
        flash('error', t('account_inactive'));
    } else {
        login_user($user);
        redirect(dashboard_home($user));
    }
    redirect('login.php');
}

$pageTitle = t('login_title');
$bodyClass = 'auth-body';
$slimNav = true;
$hideFooter = true;
$authTab = 'login';
require __DIR__ . '/includes/header.php';
?>
<section class="split-auth">
    <div class="split-form">
        <div class="split-form-inner">
            <?php require __DIR__ . '/includes/auth-tabs.php'; ?>
            <h1><?= e(t('login_title')) ?></h1>
            <p class="auth-lead"><?= e(t('login_sub')) ?></p>
            <?php render_flash(); ?>
            <form method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label><?= e(t('email')) ?></label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" required placeholder="name@ataa-hail.sa">
                    </div>
                </div>
                <div class="form-group">
                    <label><?= e(t('password')) ?></label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" required>
                    </div>
                </div>
                <button class="btn btn-primary btn-block" type="submit"><?= e(t('login')) ?></button>
            </form>
            
        </div>
    </div>
    <?php require __DIR__ . '/includes/auth-visual.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
