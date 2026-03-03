<?php
session_start();
if (!is_dir('tokens')) mkdir('tokens', 0777, true);

// 🛡️ SECURITY: Sirf tabhi token do jab request aapke shortlink se aaye
// Referrer check se bypasser ko direct link nahi milega
$allowed_referrer = 'just2earn.com'; // Isko apne exact shortlink domain se badal lo
$referrer = parse_url($_SERVER['HTTP_REFERER'], PHP_URL_HOST);

if (strpos($referrer, $allowed_referrer) === false) {
    // Bina shortlink ke aane par dummy page par bhejo
    header("Location: getkey.html?status=bypassed");
    exit;
}

$token = bin2hex(random_bytes(16));
$fingerprint = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);

$data = [
    'fp' => $fingerprint,
    'status' => 'active',
    'time' => time()
];

file_put_contents("tokens/" . $token . ".json", json_encode($data));
header("Location: getkey.html?auth=$token");
exit;
?>
