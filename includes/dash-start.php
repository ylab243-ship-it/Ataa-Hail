<?php
$user = $user ?? require_login();
$dashTitle = $dashTitle ?? t('dashboard');
?>
<!DOCTYPE html>
<html lang="<?= e(html_lang()) ?>" dir="<?= e(dir_attr()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($dashTitle) ?> | <?= e(t('site_name')) ?></title>
    <link rel="icon" type="image/png" href="<?= e(logo_url()) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
<body class="dashboard-body <?= e($dashBodyClass ?? '') ?>"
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
<div class="a11y-bar" role="toolbar" aria-label="<?= e(t('a11y_title')) ?>">
    <button type="button" class="a11y-btn" data-a11y="font-up" title="<?= e(t('a11y_font_up')) ?>"><i class="fas fa-plus"></i> A</button>
    <button type="button" class="a11y-btn" data-a11y="font-down" title="<?= e(t('a11y_font_down')) ?>"><i class="fas fa-minus"></i> A</button>
    <button type="button" class="a11y-btn" data-a11y="contrast" title="<?= e(t('a11y_contrast')) ?>"><i class="fas fa-adjust"></i></button>
    <button type="button" class="a11y-btn" data-a11y="reset" title="<?= e(t('a11y_reset')) ?>"><i class="fas fa-undo"></i></button>
</div>
<div class="app-shell">
    <header class="app-top">
        <div class="logo-area">
            <button class="mobile-toggle" id="sideToggle" type="button"><i class="fas fa-bars"></i></button>
            <a href="<?= e(app_url('index.php')) ?>" class="logo-area">
                <?= brand_logo('brand-logo brand-logo-dash') ?>
            </a>
        </div>
        <div class="nav-actions">
            <button type="button" class="theme-toggle" id="themeToggle" aria-label="<?= e(t('theme_toggle')) ?>" title="<?= e(t('theme_toggle')) ?>">
                <i class="fas fa-moon icon-moon"></i>
                <i class="fas fa-sun icon-sun"></i>
            </button>
            <div class="lang-switch">
                <a class="<?= is_ar() ? 'active' : '' ?>" href="<?= e(lang_url('ar')) ?>"><?= e(t('lang_ar')) ?></a>
                <a class="<?= !is_ar() ? 'active' : '' ?>" href="<?= e(lang_url('en')) ?>"><?= e(t('lang_en')) ?></a>
            </div>
            <?php $unread = unread_notifications_count((int) $user['id']); ?>
            <div class="notif-wrap">
                <button type="button" class="theme-toggle" id="notifToggle" aria-label="<?= e(t('notifications')) ?>">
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
            <span><?= e($user['name']) ?></span>
            <a class="btn btn-secondary btn-sm" href="<?= e(app_url('index.php')) ?>"><?= e(t('nav_home')) ?></a>
            <a class="btn btn-primary btn-sm" href="<?= e(app_url('logout.php')) ?>"><?= e(t('logout')) ?></a>
        </div>
    </header>
    <div class="app-layout">
        <aside class="app-sidebar" id="appSidebar">
            <?php if ($user['role'] === 'association' && ($user['association_slug'] ?? '') === 'daleel'): ?>
                <div class="daleel-chip"><i class="fas fa-handshake"></i> <?= e(t('daleel_badge')) ?></div>
            <?php endif; ?>

            <?php if ($user['role'] === 'volunteer'): ?>
                <a class="<?= ($dashPage ?? '') === 'home' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/index.php')) ?>"><i class="fas fa-home"></i> <?= e(t('overview')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'apps' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/applications.php')) ?>"><i class="fas fa-clipboard-list"></i> <?= e(t('my_applications')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'favorites' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/favorites.php')) ?>"><i class="fas fa-heart"></i> <?= e(t('my_favorites')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'calendar' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/calendar.php')) ?>"><i class="fas fa-calendar-alt"></i> <?= e(t('my_calendar')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'achievements' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/achievements.php')) ?>"><i class="fas fa-trophy"></i> <?= e(t('achievements')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'certs' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/certificates.php')) ?>"><i class="fas fa-certificate"></i> <?= e(t('my_certificates')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'feedback' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/feedback.php')) ?>"><i class="fas fa-star"></i> <?= e(t('feedback')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'profile' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/volunteer/profile.php')) ?>"><i class="fas fa-user"></i> <?= e(t('profile')) ?></a>
                <a href="<?= e(app_url('opportunities.php')) ?>"><i class="fas fa-search"></i> <?= e(t('browse_opps')) ?></a>
                <a href="<?= e(app_url('map.php')) ?>"><i class="fas fa-map-marked-alt"></i> <?= e(t('map_title')) ?></a>
            <?php elseif ($user['role'] === 'association'): ?>
                <a class="<?= ($dashPage ?? '') === 'home' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/association/index.php')) ?>"><i class="fas fa-home"></i> <?= e(t('overview')) ?></a>
                <?php if (can('opportunities')): ?>
                    <a class="<?= ($dashPage ?? '') === 'opps' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/association/opportunities.php')) ?>"><i class="fas fa-briefcase"></i> <?= e(t('manage_opps')) ?></a>
                <?php endif; ?>
                <?php if (can('applications')): ?>
                    <a class="<?= ($dashPage ?? '') === 'apps' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/association/applications.php')) ?>"><i class="fas fa-inbox"></i> <?= e(t('manage_apps')) ?></a>
                <?php endif; ?>
                <?php if (can('attendance')): ?>
                    <a class="<?= ($dashPage ?? '') === 'att' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/association/attendance.php')) ?>"><i class="fas fa-clock"></i> <?= e(t('attendance')) ?></a>
                <?php endif; ?>
                <?php if (can('stats')): ?>
                    <a class="<?= ($dashPage ?? '') === 'stats' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/association/stats.php')) ?>"><i class="fas fa-chart-pie"></i> <?= e(t('stats')) ?></a>
                <?php endif; ?>
                <?php if (can('manager')): ?>
                    <a class="<?= ($dashPage ?? '') === 'staff' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/association/staff.php')) ?>"><i class="fas fa-users-cog"></i> <?= e(t('staff')) ?></a>
                <?php endif; ?>
            <?php else: ?>
                <a class="<?= ($dashPage ?? '') === 'home' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/admin/index.php')) ?>"><i class="fas fa-home"></i> <?= e(t('overview')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'assocs' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/admin/associations.php')) ?>"><i class="fas fa-building"></i> <?= e(t('associations')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'users' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/admin/users.php')) ?>"><i class="fas fa-users"></i> <?= e(t('users')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'opps' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/admin/opportunities.php')) ?>"><i class="fas fa-briefcase"></i> <?= e(t('manage_opps')) ?></a>
                <a class="<?= ($dashPage ?? '') === 'feedback' ? 'active' : '' ?>" href="<?= e(app_url('dashboard/admin/feedback.php')) ?>"><i class="fas fa-comments"></i> <?= e(t('feedback')) ?></a>
            <?php endif; ?>
        </aside>
        <main class="app-main" id="mainContent">
            <?php render_flash(); ?>
