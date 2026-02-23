<?php
// includes/config.php

define('APP_NAME', 'Nepal Dhalout Udhyog');
define('CURRENCY_SYMBOL', 'NPR');
define('BASE_PATH', dirname(__DIR__)); // Root Project Path

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'handicraft_store');

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');
define('BASE_URL', $protocol . "://" . $host . $scriptDir);

define('KHALTI_SECRET_KEY', '0c775b23ed9e4ad8b4cc8bf8ce865a7c'); 
define('KHALTI_BASE_URL', 'https://a.khalti.com/api/v2/');

session_start();
?>
