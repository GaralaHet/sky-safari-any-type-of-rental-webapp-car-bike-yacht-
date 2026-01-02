<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'sky_safari');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'Sky Safari');
define('SITE_URL', 'http://localhost/sky-safari');
?>
