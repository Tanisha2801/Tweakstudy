<?php
/*
 * Facebook login: the browser sends only the access token it got from Facebook.
 * The server asks Facebook who that token belongs to and checks that the token
 * was issued for THIS app. Nothing the browser says about the person is trusted.
 *
 * Needs FB_APP_ID, FB_APP_SECRET and FB_GRAPH_VERSION in config.php.
 */

// Small GET request to the Graph API. Returns the decoded JSON or null.
if (!function_exists('fb_graph_get')) {
function fb_graph_get($url)
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    if (defined('CA_BUNDLE') && CA_BUNDLE !== '' && is_readable(CA_BUNDLE)) {
        curl_setopt($ch, CURLOPT_CAINFO, CA_BUNDLE);
    }
    $body = curl_exec($ch);
    curl_close($ch);
    if ($body === false) {
        return null;
    }
    $json = json_decode($body, true);
    return is_array($json) ? $json : null;
}
}

/*
 * Returns ['id','first_name','last_name','email','picture'] for a valid token
 * issued to this app, or null if anything is wrong (fails closed).
 */
if (!function_exists('fb_verify_token')) {
function fb_verify_token($token)
{
    if (!defined('FB_APP_ID') || !defined('FB_APP_SECRET') || FB_APP_ID === '' || FB_APP_SECRET === '') {
        error_log('Facebook login refused: FB_APP_ID / FB_APP_SECRET are not set in config.php');
        return null;
    }
    $token = (string)$token;
    if ($token === '' || strlen($token) > 1000) {
        return null;
    }

    // 1) Is the token valid, and was it issued to our app (not some other app)?
    $debug = fb_graph_get('https://graph.facebook.com/debug_token?' . http_build_query([
        'input_token'  => $token,
        'access_token' => FB_APP_ID . '|' . FB_APP_SECRET,
    ]));
    $d = $debug['data'] ?? null;
    if (!$d || empty($d['is_valid']) || (string)($d['app_id'] ?? '') !== (string)FB_APP_ID) {
        return null;
    }

    // 2) Who is it? (this call uses the person's token, so it only returns their own data)
    $version = defined('FB_GRAPH_VERSION') ? FB_GRAPH_VERSION : 'v26.0';
    $me = fb_graph_get('https://graph.facebook.com/' . $version . '/me?' . http_build_query([
        'fields'       => 'id,first_name,last_name,email,picture.type(large)',
        'access_token' => $token,
    ]));
    if (empty($me['id']) || (string)$me['id'] !== (string)($d['user_id'] ?? '')) {
        return null;
    }

    return [
        'id'         => (string)$me['id'],
        'first_name' => (string)($me['first_name'] ?? ''),
        'last_name'  => (string)($me['last_name'] ?? ''),
        'email'      => (string)($me['email'] ?? ''),
        'picture'    => (string)($me['picture']['data']['url'] ?? ''),
    ];
}
}
