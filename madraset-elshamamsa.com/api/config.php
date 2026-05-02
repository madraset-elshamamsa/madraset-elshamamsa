<?php
// DB
$secrets = require __DIR__ . '/../php/secrets.php';
define('DB_HOST', $secrets['DB_HOST']);
define('DB_NAME', $secrets['DB_NAME']);
define('DB_USER', $secrets['DB_USER']);
define('DB_PASS', $secrets['DB_PASS']);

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