<?php
/*
 * Sends a push notification to the Android app using Firebase Cloud Messaging
 * HTTP v1 (the old GCM endpoint was shut down by Google).
 *
 * Needs in config.php: FCM_PROJECT_ID, FCM_SERVICE_ACCOUNT_FILE, PUSH_SECRET
 * Call:  notification_android.php?key=PUSH_SECRET&title=..&msg=..&link=..&img=..&uid=..
 * (uid is optional. Without it, the message goes to every registered device.)
 */
require_once __DIR__ . '/db_connect.php';
$db = new DB_Connect();

// Only our own admin code may call this (it was open to anyone before).
$secret = defined('PUSH_SECRET') ? PUSH_SECRET : '';
if ($secret === '' || !hash_equals($secret, (string)($_REQUEST['key'] ?? ''))) {
    http_response_code(403);
    exit('Forbidden');
}

// Optional certificate file (see CA_BUNDLE in config.php)
function fcm_curl_ca($ch)
{
    if (defined('CA_BUNDLE') && CA_BUNDLE !== '' && is_readable(CA_BUNDLE)) {
        curl_setopt($ch, CURLOPT_CAINFO, CA_BUNDLE);
    }
}

function fcm_b64url($data)
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// Gets a short-lived OAuth token from the Firebase service-account file.
function fcm_access_token()
{
    $file = defined('FCM_SERVICE_ACCOUNT_FILE') ? FCM_SERVICE_ACCOUNT_FILE : '';
    if ($file === '' || !is_readable($file)) {
        return null;
    }
    $sa = json_decode(file_get_contents($file), true);
    if (empty($sa['client_email']) || empty($sa['private_key'])) {
        return null;
    }
    $now = time();
    $head = fcm_b64url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $claims = fcm_b64url(json_encode([
        'iss'   => $sa['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud'   => 'https://oauth2.googleapis.com/token',
        'iat'   => $now,
        'exp'   => $now + 3600,
    ]));
    $sig = '';
    if (!openssl_sign("$head.$claims", $sig, $sa['private_key'], OPENSSL_ALGO_SHA256)) {
        return null;
    }
    $jwt = "$head.$claims." . fcm_b64url($sig);

    $ch = curl_init('https://oauth2.googleapis.com/token');
    fcm_curl_ca($ch);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]),
    ]);
    $res = json_decode((string)curl_exec($ch), true);
    curl_close($ch);
    return $res['access_token'] ?? null;
}

$title = urldecode($_REQUEST['title'] ?? '');
$text  = urldecode($_REQUEST['msg'] ?? '');
$link  = urldecode($_REQUEST['link'] ?? '');
$img   = urldecode($_REQUEST['img'] ?? '');
$img   = $img === '' ? '' : 'https://tweakstudy.com/admin/images/notification/' . $img;
$uid   = $_REQUEST['uid'] ?? '';

if ($uid !== '') {
    $res = $db->select("select device_id from devices where uid='" . $uid . "'");
} else {
    $res = $db->select("select device_id from devices");
}
$tokens = [];
while ($res && ($row = mysqli_fetch_array($res))) {
    if ($row[0] !== '') {
        $tokens[] = $row[0];
    }
}

$accessToken = fcm_access_token();
if (!$accessToken || !defined('FCM_PROJECT_ID') || FCM_PROJECT_ID === '') {
    http_response_code(500);
    exit(json_encode(['error' => 'FCM is not configured (check config.php)']));
}

$url = 'https://fcm.googleapis.com/v1/projects/' . FCM_PROJECT_ID . '/messages:send';
$sent = 0;
$failed = 0;
foreach ($tokens as $token) {
    $payload = ['message' => [
        'token' => $token,
        'data'  => [   // FCM v1 only allows string values here
            'title'   => (string)$title,
            'message' => (string)$text,
            'link'    => (string)$link,
            'image'   => (string)$img,
            'date'    => date('d/m/Y'),
            'vibrate' => '1',
            'sound'   => '1',
        ],
        'android' => ['priority' => 'HIGH'],
    ]];
    $ch = curl_init($url);
    fcm_curl_ca($ch);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken, 'Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload),
    ]);
    curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code === 200) {
        $sent++;
    } else {
        $failed++;
    }
}
echo json_encode(['sent' => $sent, 'failed' => $failed]);
