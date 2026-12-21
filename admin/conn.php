<?php
// Admin panel DB connection (mysqli). Credentials come from config.php.
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config_load.php';
mysqli_report(MYSQLI_REPORT_OFF); // failed queries return false instead of throwing
$cn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
require_once __DIR__ . '/../request_escape.php';
escape_request_globals($cn);
if ($cn) {
    mysqli_set_charset($cn, 'utf8mb4');
}
?>
