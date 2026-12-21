<?php
/*
 * Copy this file to config.php and fill in the real values.
 * SAFER: save it one folder ABOVE the web root as  tweakstudy-config.php  (config_load.php
 * looks there first), so it can never be reached by a URL.
 * Never commit the real file. Any line you leave out gets a safe default.
 */

// 'local' shows errors on screen. 'live' hides them and writes to the error log.
define('APP_ENV', 'live');

// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'your_database_name');
define('DB_USER', 'your_database_user');
define('DB_PASS', 'your_database_password');

// Public site address, no trailing slash
define('SITE_URL', 'https://tweakstudy.com');

// Push notifications (Firebase Cloud Messaging v1)
// Path to the service-account JSON file, kept OUTSIDE the web folder.
define('FCM_PROJECT_ID', 'your-firebase-project-id');
define('FCM_SERVICE_ACCOUNT_FILE', '/path/outside/webroot/firebase-service-account.json');
// Long random text. admin/notify.php sends it so only our own code can trigger pushes.
define('PUSH_SECRET', 'change-me-long-random-text');

// Outgoing mail (SMTP)
define('MAIL_FROM', 'support@yourdomain.com');
define('MAIL_PASSWORD', 'your_mail_password');

// Facebook login
define('FB_APP_ID', 'your_facebook_app_id');
define('FB_APP_SECRET', 'your_facebook_app_secret');
define('FB_GRAPH_VERSION', 'v26.0');

// Certificate file for HTTPS calls to Facebook and Firebase. Needed on local WAMP only;
// leave empty on a live server that already has certificates configured in php.ini.
define('CA_BUNDLE', '');

// Google reCAPTCHA (contact form). Create keys at google.com/recaptcha/admin for your live domain.
define('RECAPTCHA_SITE_KEY', 'your_recaptcha_site_key');
define('RECAPTCHA_SECRET_KEY', 'your_recaptcha_secret_key');

if (APP_ENV === 'live') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
} else {
    ini_set('display_errors', '1');
}
