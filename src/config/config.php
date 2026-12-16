<?php

use Dotenv\Dotenv;

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__, 2));
}

$dotenv = Dotenv::createImmutable(BASE_PATH);
$dotenv->safeLoad();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$env = static function (string $key, ?string $default = null): ?string {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($value === false || $value === null || $value === '') {
        return $default;
    }
    return (string) $value;
};

if (!defined('APP_URL')) {
    $appUrl = $env('APP_URL');
    if (!$appUrl && ($vercelUrl = $env('VERCEL_URL'))) {
        $appUrl = 'https://' . $vercelUrl;
    }
    define('APP_URL', rtrim($appUrl ?? 'http://localhost:8000', '/'));
}
if (!defined('APP_ENV')) {
    define('APP_ENV', $env('APP_ENV', 'production'));
}
if (!defined('VIEW_PATH')) {
    define('VIEW_PATH', BASE_PATH . '/views');
}
if (!defined('ASSET_URL')) {
    define('ASSET_URL', APP_URL . '/assets');
}