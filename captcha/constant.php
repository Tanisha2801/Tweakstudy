<?php
// reCAPTCHA keys now live in config.php (RECAPTCHA_SITE_KEY / RECAPTCHA_SECRET_KEY).
require_once __DIR__ . '/../config_load.php';
if (!defined('SITE_KEY'))   { define('SITE_KEY',   RECAPTCHA_SITE_KEY); }
if (!defined('SECRET_KEY')) { define('SECRET_KEY', RECAPTCHA_SECRET_KEY); }
?>
