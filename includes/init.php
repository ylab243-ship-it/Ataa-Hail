<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/features.php';

if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
    $query = $_GET;
    unset($query['lang']);
    $uri = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
    $qs = http_build_query($query);
    header('Location: ' . $uri . ($qs ? '?' . $qs : ''));
    exit;
}

if (empty($_SESSION['lang'])) {
    $_SESSION['lang'] = 'ar';
}

$translations = require APP_ROOT . '/lang/' . lang() . '.php';

$script = basename($_SERVER['SCRIPT_NAME'] ?? '');
if ($script !== 'install.php' && !db_ready()) {
    redirect('install.php');
}

if ($script !== 'install.php' && db_ready()) {
    ensure_schema();
    ensure_advanced_schema();
}
