<?php
// DB
require_once __DIR__ . '/../php/secrets_loader.php';

define('DB_HOST', site_secret('DB_HOST'));
define('DB_NAME', site_secret('DB_NAME'));
define('DB_USER', site_secret('DB_USER'));
define('DB_PASS', site_secret('DB_PASS'));

function connect()
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
