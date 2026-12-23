<div class="auth-tabs">
    <a class="<?= ($authTab ?? '') === 'login' ? 'active' : '' ?>" href="<?= e(app_url('login.php')) ?>"><?= e(t('login')) ?></a>
    <a class="<?= ($authTab ?? '') === 'register' ? 'active' : '' ?>" href="<?= e(app_url('register.php')) ?>"><?= e(t('register_title')) ?></a>
</div>
