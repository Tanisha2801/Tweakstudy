<?php
/*
 * Loads the settings file and fills in anything that is missing, so one missing
 * line in config.php can never cause a blank page / 500 error.
 *
 * The settings file is searched in this order:
 *   1) one folder ABOVE the web root, named  tweakstudy-config.php   (safest: not reachable by URL)
 *   2) config.php next to this file
 * Copy config.sample.php to one of those names and fill it in.
 */
if (!defined('TWEAKSTUDY_CONFIG_LOADED')) {
    define('TWEAKSTUDY_CONFIG_LOADED', true);

    $__candidates = [];
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $__candidates[] = dirname(rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')) . '/tweakstudy-config.php';
    }
    $__candidates[] = __DIR__ . '/config.php';
    foreach ($__candidates as $__file) {
        if (is_file($__file)) {
            require_once $__file;
            break;
        }
    }
    unset($__candidates, $__file);

    // Safe defaults for every setting the code reads.
    $__defaults = [
        'APP_ENV'                  => 'live',     // unknown = hide errors from visitors
        'DB_HOST'                  => 'localhost',
        'DB_NAME'                  => '',
        'DB_USER'                  => '',
        'DB_PASS'                  => '',
        'SITE_URL'                 => '',
        'FCM_PROJECT_ID'           => '',
        'FCM_SERVICE_ACCOUNT_FILE' => '',
        'PUSH_SECRET'              => '',
        'MAIL_FROM'                => '',
        'MAIL_PASSWORD'            => '',
        'FB_APP_ID'                => '',
        'FB_APP_SECRET'            => '',
        'FB_GRAPH_VERSION'         => 'v26.0',
        'CA_BUNDLE'                => '',
        'RECAPTCHA_SITE_KEY'       => '',
        'RECAPTCHA_SECRET_KEY'     => '',
    ];
    foreach ($__defaults as $__name => $__value) {
        if (!defined($__name)) {
            define($__name, $__value);
        }
    }
    unset($__defaults, $__name, $__value);

    if (APP_ENV === 'live') {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
    }
}
