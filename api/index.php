<?php
// Vercel serverless entry point.
// Normalize server vars so the app detects the base path as root.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

// Serverless filesystems are read-only except /tmp.
if (getenv('VERCEL')) {
    $sessionDir = '/tmp/sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0777, true);
    }
    if (is_dir($sessionDir) && is_writable($sessionDir)) {
        session_save_path($sessionDir);
    }
}

require __DIR__ . '/../public/index.php';
