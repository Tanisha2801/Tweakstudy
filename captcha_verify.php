<?php
/*
 * Server-side reCAPTCHA check. Asks Google whether the visitor's answer is real,
 * using the secret key from config.php. A cookie or a hidden field can not replace this.
 *
 *   require_once __DIR__ . '/captcha_verify.php';
 *   if (ts_recaptcha_ok()) { ... }
 */
require_once __DIR__ . '/config_load.php';

function ts_recaptcha_ok()
{
    // Local testing only: no secret key set AND APP_ENV is 'local'. Never true on a live setup.
    if (APP_ENV === 'local' && RECAPTCHA_SECRET_KEY === '') {
        return true;
    }
    if (RECAPTCHA_SECRET_KEY === '') {
        return false;
    }
    $answer = isset($_POST['g-recaptcha-response']) ? (string)$_POST['g-recaptcha-response'] : '';
    if ($answer === '' || strlen($answer) > 5000) {
        return false;
    }

    $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'secret'   => RECAPTCHA_SECRET_KEY,
            'response' => $answer,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
    ]);
    if (defined('CA_BUNDLE') && CA_BUNDLE !== '' && is_readable(CA_BUNDLE)) {
        curl_setopt($ch, CURLOPT_CAINFO, CA_BUNDLE);
    }
    $body = curl_exec($ch);
    curl_close($ch);
    if ($body === false) {
        return false; // could not reach Google: refuse rather than let bots in
    }
    $json = json_decode($body, true);
    return is_array($json) && !empty($json['success']);
}
