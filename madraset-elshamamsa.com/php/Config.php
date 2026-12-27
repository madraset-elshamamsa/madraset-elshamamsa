<?php
require_once __DIR__ . '/secrets_loader.php';
require_once __DIR__ . '/security_helpers/db_query.php';

if (!defined('DB_SERVER'))
   define('DB_SERVER', site_secret('DB_HOST'));
if (!defined('DB_USERNAME'))
   define('DB_USERNAME', site_secret('DB_USER'));
if (!defined('DB_PASSWORD'))
   define('DB_PASSWORD', site_secret('DB_PASS'));
if (!defined('DB_DATABASE'))
   define('DB_DATABASE', site_secret('DB_NAME'));
$db = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_DATABASE);
$db->set_charset("utf8");
?>