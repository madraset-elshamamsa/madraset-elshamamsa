<?php
   require_once __DIR__ . '/secrets_loader.php';

   define('DB_SERVER', site_secret('DB_HOST'));
   define('DB_USERNAME', site_secret('DB_USER'));
   define('DB_PASSWORD', site_secret('DB_PASS'));
   define('DB_DATABASE', site_secret('DB_NAME'));
   $db = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);
   $db->set_charset("utf8");
?>
