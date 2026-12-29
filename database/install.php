<?php
/**
 * One-command database installer (CLI only).
 *
 *   php database/install.php
 *
 * WARNING: this drops and recreates the store tables, then loads the demo catalog.
 * Edit app/config.php or set DB_* environment variables to match your MySQL setup.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This installer can only be run from the command line.\n");
}

define('ROOT_PATH', dirname(__DIR__));
$config = require ROOT_PATH . '/app/config.php';
$db = $config['db'];

try {
    $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $db['host'], $db['port']);
    $pdo = new PDO($dsn, (string) $db['user'], (string) $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => true,
    ]);

    $pdo->exec((string) file_get_contents(__DIR__ . '/schema.sql'));
    $pdo->exec((string) file_get_contents(__DIR__ . '/seed.sql'));

    echo "✔ Database `{$db['name']}` installed with demo catalog and settings.\n";
    echo "  Storefront : http://127.0.0.1:8000/\n";
    echo "  Admin      : http://127.0.0.1:8000/admin/login\n";
    echo "  Email      : admin@bluessentials.test\n";
    echo "  Password   : Admin@1234  (change this after your first sign-in)\n";
    echo "\nNext step: php -S 127.0.0.1:8000 -t public public/router.php\n";
} catch (Throwable $e) {
    fwrite(STDERR, "✖ Installation failed: " . $e->getMessage() . "\n");
    fwrite(STDERR, "  Check that MySQL is running and the DB credentials in app/config.php are correct.\n");
    exit(1);
}
