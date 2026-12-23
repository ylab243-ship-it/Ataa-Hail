<?php
$user = current_user();
$pageTitle = $pageTitle ?? t('site_name');
?>
<!DOCTYPE html>
<html lang="<?= e(html_lang()) ?>" dir="<?= e(dir_attr()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(t('site_desc')) ?>">
    <title><?= e($pageTitle) ?> | <?= e(t('site_name')) ?></title>
    <link rel="icon" type="image/png" href="<?= e(logo_url()) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Aref+Ruqaa:wght@400;700&family=Cairo:wght@300;400;600;700;900&family=Scheherazade+New:wght@400;700&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/style.css')) ?>">
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('ataa-theme') || 'light';
                if (theme === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
                var font = localStorage.getItem('ataa-font') || '100';
                document.documentElement.style.fontSize = font + '%';
                if (localStorage.getItem('ataa-contrast') === '1') document.documentElement.classList.add('high-contrast');
            } catch (e) {}
        })();
    </script>
</head>
<body class="<?= e($bodyClass ?? '') ?>"
      data-csrf="<?= e(csrf_token()) ?>"
      data-fav-url="<?= e(app_url('api/favorite.php')) ?>"
      data-login-url="<?= e(app_url('login.php')) ?>"
      data-notif-url="<?= e(app_url('api/notifications.php')) ?>"
      data-ai-url="<?= e(app_url('api/ai-assistant.php')) ?>"
      data-i18n-copied="<?= e(t('link_copied')) ?>"
      data-i18n-fav-add="<?= e(t('fav_added')) ?>"
      data-i18n-fav-remove="<?= e(t('fav_removed')) ?>"
      data-i18n-login-fav="<?= e(t('login_to_favorite')) ?>"
      data-i18n-ai-title="<?= e(t('ai_title')) ?>"
      data-i18n-ai-placeholder="<?= e(t('ai_placeholder')) ?>"
      data-i18n-ai-send="<?= e(t('send')) ?>">
<a class="skip-link" href="#mainContent"><?= e(t('skip_content')) ?></a>

<?php if (!empty($slimNav)): ?>
<nav class="auth-top">
    <a class="logo-area" href="<?= e(app_url('index.php')) ?>"><?= brand_logo('brand-logo') ?></a>
    <div class="nav-actions">
        <button type="button" class="theme-toggle" id="themeToggle" aria-label="<?= e(t('theme_toggle')) ?>" title="<?= e(t('theme_toggle')) ?>">
            <i class="fas fa-moon icon-moon"></i>
            <i class="fas fa-sun icon-sun"></i>
        </button>
        <div class="lang-switch">
            <a class="<?= is_ar() ? 'active' : '' ?>" href="<?= e(lang_url('ar')) ?>"><?= e(t('lang_ar')) ?></a>
            <a class="<?= !is_ar() ? 'active' : '' ?>" href="<?= e(lang_url('en')) ?>"><?= e(t('lang_en')) ?></a>
        </div>
        <a class="btn btn-secondary btn-sm" href="<?= e(app_url('index.php')) ?>"><?= e(t('nav_home')) ?></a>
    </div>
</nav>
<?php else: ?>
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a class="logo-area" href="<?= e(app_url('index.php')) ?>">
            <?= brand_logo('brand-logo') ?>
        </a>
        <ul class="nav-links">
            <li><a href="<?= e(app_url('index.php')) ?>"><?= e(t('nav_home')) ?></a></li>
            <li><a href="<?= e(app_url('index.php#features')) ?>"><?= e(t('nav_features')) ?></a></li>
            <li><a href="<?= e(app_url('opportunities.php')) ?>"><?= e(t('nav_opps')) ?></a></li>
            <li><a href="<?= e(app_url('associations.php')) ?>"><?= e(t('nav_entities')) ?></a></li>
            <li><a href="<?= e(app_url('map.php')) ?>"><?= e(t('map_title')) ?></a></li>
            <li><a href="<?= e(app_url('index.php#associations')) ?>"><?= e(t('nav_assoc')) ?></a></li>
            <li><a href="<?= e(app_url('index.php#certificates')) ?>"><?= e(t('nav_certs')) ?></a></li>
            <li><a href="<?= e(app_url('verify.php')) ?>"><?= e(t('verify')) ?></a></li>
            <li><a href="<?= e(app_url('contact.php')) ?>"><?= e(t('nav_contact')) ?></a></li>
            <?php if ($user): ?>
                <li class="mobile-only"><a href="<?= e(app_url(dashboard_home($user))) ?>"><?= e(t('dashboard')) ?></a></li>
                <li class="mobile-only"><a href="<?= e(app_url('logout.php')) ?>"><?= e(t('logout')) ?></a></li>
            <?php else: ?>
                <li class="mobile-only"><a href="<?= e(app_url('login.php')) ?>"><?= e(t('login')) ?></a></li>
                <li class="mobile-only"><a href="<?= e(app_url('register.php')) ?>"><?= e(t('register')) ?></a></li>
            <?php endif; ?>
        </ul>
        <div class="nav-actions">
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="<?= e(t('theme_toggle')) ?>" title="<?= e(t('theme_toggle')) ?>">
                <i class="fas fa-moon icon-moon"></i>
                <i class="fas fa-sun icon-sun"></i>
            </button>
            <div class="lang-switch">
                <a class="<?= is_ar() ? 'active' : '' ?>" href="<?= e(lang_url('ar')) ?>"><?= e(t('lang_ar')) ?></a>
                <a class="<?= !is_ar() ? 'active' : '' ?>" href="<?= e(lang_url('en')) ?>"><?= e(t('lang_en')) ?></a>
            </div>
            <?php if ($user): ?>
                <?php $unread = unread_notifications_count((int) $user['id']); ?>
                <div class="notif-wrap">
                    <button type="button" class="theme-toggle" id="notifToggle" aria-label="<?= e(t('notifications')) ?>" title="<?= e(t('notifications')) ?>">
                        <i class="fas fa-bell"></i>
                        <?php if ($unread > 0): ?><span class="notif-badge" id="notifBadge"><?= $unread ?></span><?php endif; ?>
                    </button>
                    <div class="notif-panel" id="notifPanel" hidden>
                        <div class="notif-panel-head">
                            <strong><?= e(t('notifications')) ?></strong>
                            <button type="button" class="btn btn-secondary btn-sm" id="notifReadAll"><?= e(t('mark_all_read')) ?></button>
                        </div>
                        <div class="notif-list" id="notifList"><div class="table-empty"><?= e(t('loading')) ?></div></div>
                    </div>
                </div>
                <a href="<?= e(app_url(dashboard_home($user))) ?>" class="btn btn-secondary"><?= e(t('dashboard')) ?></a>
                <a href="<?= e(app_url('logout.php')) ?>" class="btn btn-primary"><?= e(t('logout')) ?></a>
            <?php else: ?>
                <a href="<?= e(app_url('login.php')) ?>" class="btn btn-secondary"><?= e(t('login')) ?></a>
                <a href="<?= e(app_url('register.php')) ?>" class="btn btn-primary"><?= e(t('register')) ?></a>
            <?php endif; ?>
        </div>
        <button class="mobile-toggle" id="mobileToggle" type="button"><i class="fas fa-bars"></i></button>
    </div>
</nav>
<?php endif; ?>
<main id="mainContent">
