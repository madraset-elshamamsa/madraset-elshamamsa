<?php
   $secrets = require __DIR__ . '/secrets.php';
   define('DB_SERVER', $secrets['DB_HOST']);
   define('DB_USERNAME', $secrets['DB_USER']);
   define('DB_PASSWORD', $secrets['DB_PASS']);
   define('DB_DATABASE', $secrets['DB_NAME']);
   $db = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);
   $db->set_charset("utf8");
?>