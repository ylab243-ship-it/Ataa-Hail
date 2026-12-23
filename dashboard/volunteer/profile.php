<?php
require_once dirname(__DIR__, 2) . '/includes/init.php';
$user = require_role(['volunteer']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $city = trim((string) ($_POST['city'] ?? ''));
    $bio = trim((string) ($_POST['bio'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($name === '') {
        flash('error', t('fill_required'));
    } else {
        if ($password !== '') {
            db()->prepare('UPDATE users SET name=?, phone=?, city=?, bio=?, password=? WHERE id=?')
                ->execute([$name, $phone, $city, $bio, password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        } else {
            db()->prepare('UPDATE users SET name=?, phone=?, city=?, bio=? WHERE id=?')
                ->execute([$name, $phone, $city, $bio, $user['id']]);
        }
        flash('success', t('profile_updated'));
        redirect('dashboard/volunteer/profile.php');
    }
}

$dashTitle = t('profile');
$dashPage = 'profile';
require dirname(__DIR__, 2) . '/includes/dash-start.php';
?>
<div class="dash-head">
    <div>
        <h2><?= e(t('profile')) ?></h2>
        <p><?= e(t('profile_sub')) ?></p>
    </div>
</div>
<div class="panel-card form-card">
    <form method="post">
        <?= csrf_field() ?>
        <div class="form-group"><label><?= e(t('full_name')) ?></label><input name="name" value="<?= e($user['name']) ?>" required></div>
        <div class="form-grid">
            <div class="form-group"><label><?= e(t('phone')) ?></label><input name="phone" value="<?= e($user['phone']) ?>"></div>
            <div class="form-group"><label><?= e(t('city')) ?></label><input name="city" value="<?= e($user['city']) ?>"></div>
        </div>
        <div class="form-group"><label><?= e(t('bio')) ?></label><textarea name="bio"><?= e($user['bio']) ?></textarea></div>
        <div class="form-group"><label><?= e(t('change_password')) ?></label><input type="password" name="password" placeholder="<?= e(t('keep_blank')) ?>"></div>
        <button class="btn btn-primary" type="submit"><?= e(t('save')) ?></button>
    </form>
</div>
<?php require dirname(__DIR__, 2) . '/includes/dash-end.php'; ?>
