<?php
/**
 * BluEssentials Hardware — application bootstrap.
 * Compatible with PHP 7.4+ (no PHP 8-only syntax).
 */

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_START', microtime(true));

require_once ROOT_PATH . '/app/Database.php';
require_once ROOT_PATH . '/app/Router.php';
require_once ROOT_PATH . '/app/helpers.php';
require_once ROOT_PATH . '/app/Auth.php';
require_once ROOT_PATH . '/app/Cart.php';

$config = require ROOT_PATH . '/app/config.php';

date_default_timezone_set((string) ($config['timezone'] ?? 'Africa/Nairobi'));
error_reporting(E_ALL);
ini_set('display_errors', !empty($config['debug']) ? '1' : '0');
ini_set('log_errors', '1');

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('bluessentials_session');
    session_start();
}

foreach (glob(ROOT_PATH . '/app/Controllers/*.php') as $controllerFile) {
    require_once $controllerFile;
}
foreach (glob(ROOT_PATH . '/app/Controllers/Admin/*.php') as $controllerFile) {
    require_once $controllerFile;
}
