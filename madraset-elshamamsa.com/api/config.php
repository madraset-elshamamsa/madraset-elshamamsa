<?php
// DB
require_once __DIR__ . '/../php/secrets_loader.php';

define('DB_HOST', site_secret('DB_HOST'));
define('DB_NAME', site_secret('DB_NAME'));
define('DB_USER', site_secret('DB_USER'));
define('DB_PASS', site_secret('DB_PASS'));
$databasePort = filter_var(site_secret('DB_PORT', 3306), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>65535]]);
if ($databasePort === false) throw new RuntimeException('Invalid database port configuration');
define('DB_PORT', $databasePort);

function connect()
{
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
