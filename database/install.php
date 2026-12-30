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
    $dbName = (string) $db['name'];
    if (!preg_match('/^[A-Za-z0-9_]+$/', $dbName)) {
        throw new RuntimeException('The database name may only contain letters, digits and underscores.');
    }

    $dsn = sprintf('mysql:host=%s;port=%s;charset=utf8mb4', $db['host'], $db['port']);
    $pdo = new PDO($dsn, (string) $db['user'], (string) $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => true,
    ]);

    // The SQL files reference the default database name; point them at the configured one instead.
    $stripDatabaseStatements = static function (string $sql): string {
        return (string) preg_replace('/^[ \t]*(?:CREATE\s+DATABASE|USE)\b[^;]*;[ \t]*\r?\n?/mi', '', $sql);
    };

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbName`");
    $pdo->exec($stripDatabaseStatements((string) file_get_contents(__DIR__ . '/schema.sql')));
    $pdo->exec($stripDatabaseStatements((string) file_get_contents(__DIR__ . '/seed.sql')));

    echo "✔ Database `{$db['name']}` installed with demo catalog and settings.\n";
    echo "  Storefront : http://127.0.0.1:8000/\n";
    echo "  Admin      : http://127.0.0.1:8000/admin/login\n";
    echo "  Email      : admin@blueessentials.co.ke\n";
    echo "  Password   : Admin@1234  (change this after your first sign-in)\n";
    echo "\nNext step: php -S 127.0.0.1:8000 -t public public/router.php\n";
} catch (Throwable $e) {
    fwrite(STDERR, "✖ Installation failed: " . $e->getMessage() . "\n");
    fwrite(STDERR, "  Check that MySQL is running and the DB credentials in app/config.php are correct.\n");
    exit(1);
}
