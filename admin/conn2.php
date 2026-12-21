<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config_load.php';
mysqli_report(MYSQLI_REPORT_OFF);
$cn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
require_once __DIR__ . '/../request_escape.php';
escape_request_globals($cn);
?>
