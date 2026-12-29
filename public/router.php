<?php
/**
 * Router for PHP's built-in development server:
 *   php -S 127.0.0.1:8000 -t public public/router.php
 * Serves existing static files directly and sends everything else to index.php.
 */

if (PHP_SAPI === 'cli-server') {
    $uriPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    $decoded = is_string($uriPath) ? rawurldecode($uriPath) : '/';

    // Never serve hidden files or PHP files other than the front controller.
    $isHidden = (bool) preg_match('#/\.#', $decoded);
    $isPhp = strtolower((string) pathinfo($decoded, PATHINFO_EXTENSION)) === 'php';

    if (!$isHidden && !$isPhp) {
        $docRoot = realpath(__DIR__);
        $file = realpath(__DIR__ . $decoded);
        if ($docRoot !== false && $file !== false && strpos($file, $docRoot) === 0 && is_file($file)) {
            return false;
        }
    }
}

require __DIR__ . '/index.php';
