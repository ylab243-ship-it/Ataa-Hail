<?php
declare(strict_types=1);

define('APP_NAME_AR', 'عطاء حائل');
define('APP_NAME_EN', 'Ataa Hail');
define('APP_ROOT', dirname(__DIR__));
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ataa_hail');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function app_base(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $docRaw = str_replace('\\', '/', (string) ($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $rootRaw = str_replace('\\', '/', APP_ROOT);
    $doc = str_replace('\\', '/', (string) (realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: $docRaw));
    $root = str_replace('\\', '/', (string) (realpath(APP_ROOT) ?: $rootRaw));

    // Normal case: project lives under DocumentRoot
    if ($doc !== '' && str_starts_with(strtolower($root), strtolower($doc))) {
        $base = substr($root, strlen($doc));
    } elseif ($docRaw !== '' && is_dir(rtrim($docRaw, '/') . '/' . basename(APP_ROOT))) {
        // Junction/symlink case (e.g. xampp5/htdocs/ataa -> xampp/htdocs/ataa)
        $base = '/' . basename(APP_ROOT);
    } else {
        // Fallback from current script path: /ataa/... or /ataa/dashboard/...
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        if (preg_match('#^(.*?)/(?:dashboard|api)(?:/|$)#', $script, $m)) {
            $base = $m[1];
        } else {
            $base = str_replace('\\', '/', dirname($script));
        }
        if ($base === '/' || $base === '.' || $base === '\\') {
            $base = '';
        }
    }

    $base = rtrim(str_replace('\\', '/', (string) $base), '/');
    return $base;
}

function app_url(string $path = ''): string
{
    return app_base() . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}
