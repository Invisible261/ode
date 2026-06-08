<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/functions.php';

spl_autoload_register(function (string $class): void {
    $map = [
        'controllers' => BASE_PATH . '/app/controllers/',
        'models'      => BASE_PATH . '/app/models/',
        'helpers'     => BASE_PATH . '/app/helpers/',
        'middleware'  => BASE_PATH . '/app/middleware/',
        'scorer'      => BASE_PATH . '/engine/scorer/',
        'ai'          => BASE_PATH . '/ai/',
    ];
    foreach ($map as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

session_name(SESSION_NAME);
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
session_start();

if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

date_default_timezone_set('America/New_York');

// Load .env if exists
if (file_exists(BASE_PATH . '/.env')) {
    $lines = file(BASE_PATH . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        putenv($line);
    }
}