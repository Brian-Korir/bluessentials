<?php
/**
 * BluEssentials Hardware — front controller.
 * All storefront and admin requests are routed through this file.
 */

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

// Every POST request must carry a valid CSRF token.
if (is_post() && !verify_csrf()) {
    abort(419, 'Your session expired or the form could not be verified. Please go back, refresh the page and try again.');
}

$router = require ROOT_PATH . '/app/routes.php';

$uri = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
$uri = is_string($uri) && $uri !== '' ? $uri : '/';

// Strip the sub-directory when the app lives in /bluessentials/public.
$base = base_url();
if ($base !== '') {
    if ($uri === $base) {
        $uri = '/';
    } elseif (strpos($uri, $base . '/') === 0) {
        $uri = substr($uri, strlen($base));
    }
}

$path = '/' . trim(rawurldecode($uri), '/');
if ($path === '//') {
    $path = '/';
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    $router->dispatch($method, $path);
} catch (Throwable $e) {
    error_log('[BluEssentials] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

    if (!headers_sent()) {
        http_response_code(500);
    }

    if ((bool) config('debug')) {
        $message = $e->getMessage();
        $file = $e->getFile();
        $line = $e->getLine();
        $trace = $e->getTraceAsString();
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>Application error</title><style>body{margin:0;padding:40px;background:#0b1f3a;color:#e8eefc;font:15px/1.6 ui-monospace,Menlo,Consolas,monospace}'
            . 'h1{font:700 26px/1.2 system-ui,sans-serif;color:#ffb020;margin:0 0 8px}.box{max-width:1000px;margin:0 auto}'
            . '.msg{background:#132a4a;border:1px solid #29456f;border-radius:12px;padding:18px 20px;margin:18px 0}'
            . 'pre{white-space:pre-wrap;background:#081729;border-radius:12px;padding:18px 20px;overflow:auto;font-size:12.5px;color:#a9bfe0}'
            . 'code{color:#ffd27a}</style></head><body><div class="box"><h1>Application error (debug mode)</h1>'
            . '<div class="msg"><strong>' . e($message) . '</strong><br><code>' . e($file) . ':' . (int) $line . '</code></div>'
            . '<pre>' . e($trace) . '</pre></div></body></html>';
    } else {
        abort(500, 'Something went wrong on our side. Please try again in a moment, or contact us if the problem continues.');
    }
}
