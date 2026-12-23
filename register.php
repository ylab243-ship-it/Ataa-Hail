<?php
require_once __DIR__ . '/includes/init.php';

if (current_user()) {
    redirect(dashboard_home());
}

$type = ($_GET['type'] ?? 'volunteer') === 'association' ? 'association' : 'volunteer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $city = trim((string) ($_POST['city'] ?? 'حائل'));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    $type = ($_POST['account_type'] ?? 'volunteer') === 'association' ? 'association' : 'volunteer';
    $assocAr = trim((string) ($_POST['assoc_name_ar'] ?? ''));
    $assocEn = trim((string) ($_POST['assoc_name_en'] ?? ''));

    if ($name === '' || $email === '' || $password === '' || ($type === 'association' && ($assocAr === '' || $assocEn === ''))) {
        flash('error', t('fill_required'));
    } elseif (strlen($password) < 6) {
        flash('error', t('weak_password'));
    } elseif ($password !== $confirm) {
        flash('error', t('passwords_mismatch'));
    } else {
        $exists = db()->prepare('SELECT id FROM users WHERE email = ?');
        $exists->execute([$email]);
        if ($exists->fetch()) {
            flash('error', t('email_exists'));
        } else {
            $assocId = null;
            $status = 'active';
            $permission = null;
            if ($type === 'association') {
                $slug = preg_replace('/[^a-z0-9]+/i', '-', strtolower($assocEn)) ?: ('assoc-' . time());
                db()->prepare('INSERT INTO associations (name_ar, name_en, slug, email, phone, city, status) VALUES (?,?,?,?,?,?,?)')
                    ->execute([$assocAr, $assocEn, $slug, $email, $phone, $city, 'pending']);
                $assocId = (int) db()->lastInsertId();
                $status = 'pending';
                $permission = 'manager';
            }
            db()->prepare('INSERT INTO users (name, email, password, phone, role, association_id, permission, city, status) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $type, $assocId, $permission, $city, $status]);
            flash('success', $type === 'association' ? t('assoc_pending') : t('register_ok'));
            redirect('login.php');
        }
    }
}

$pageTitle = t('register_title');
$bodyClass = 'auth-body';
$slimNav = true;
$hideFooter = true;
$authTab = 'register';
require __DIR__ . '/includes/header.php';
?>
<section class="split-auth">
    <div class="split-form">
        <div class="split-form-inner">
            <?php require __DIR__ . '/includes/auth-tabs.php'; ?>
            <h1><?= e(t('register_title')) ?></h1>
            <p class="auth-lead"><?= e(t('register_sub')) ?></p>
            <?php render_flash(); ?>
            <form method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label><?= e(t('account_type')) ?></label>
                    <div class="account-type">
                        <label>
                            <input type="radio" name="account_type" value="volunteer" <?= $type === 'volunteer' ? 'checked' : '' ?>>
                            <i class="fas fa-user"></i>
                            <span><?= e(t('type_volunteer')) ?></span>
                        </label>
                        <label>
                            <input type="radio" name="account_type" value="association" <?= $type === 'association' ? 'checked' : '' ?>>
                            <i class="fas fa-building"></i>
                            <span><?= e(t('type_association')) ?></span>
                        </label>
                    </div>
                </div>
                <div class="form-grid" id="assocFields" style="<?= $type === 'association' ? '' : 'display:none;' ?>">
                    <div class="form-group"><label><?= e(t('assoc_name_ar')) ?></label><input name="assoc_name_ar"></div>
                    <div class="form-group"><label><?= e(t('assoc_name_en')) ?></label><input name="assoc_name_en"></div>
                </div>
                <div class="form-group">
                    <label><?= e(t('full_name')) ?></label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input name="name" required>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label><?= e(t('email')) ?></label>
                        <div class="input-icon"><i class="fas fa-envelope"></i><input type="email" name="email" required></div>
                    </div>
                    <div class="form-group">
                        <label><?= e(t('phone')) ?></label>
                        <div class="input-icon"><i class="fas fa-phone"></i><input name="phone"></div>
                    </div>
                    <div class="form-group">
                        <label><?= e(t('city')) ?></label>
                        <div class="input-icon"><i class="fas fa-map-marker-alt"></i><input name="city" value="حائل"></div>
                    </div>
                    <div class="form-group">
                        <label><?= e(t('password')) ?></label>
                        <div class="input-icon"><i class="fas fa-lock"></i><input type="password" name="password" required></div>
                    </div>
                    <div class="form-group full">
                        <label><?= e(t('confirm_password')) ?></label>
                        <div class="input-icon"><i class="fas fa-lock"></i><input type="password" name="confirm_password" required></div>
                    </div>
                </div>
                <button class="btn btn-primary btn-block" type="submit"><?= e(t('register')) ?></button>
            </form>
        </div>
    </div>
    <?php require __DIR__ . '/includes/auth-visual.php'; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
