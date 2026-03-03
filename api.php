<?php
session_start();
error_reporting(0);
header("Content-Type: application/json");

$auth = $_GET['auth'] ?? '';
$token_path = "tokens/" . $auth . ".json";

// 1. INSTANT BURN: Request aate hi file delete
if ($auth && file_exists($token_path)) {
    $data = json_decode(file_get_contents($token_path), true);
    unlink($token_path); 
} else {
    // Agar token pehle hi burn ho chuka hai ya galat hai
    die(json_encode(["status"=>"error", "msg"=>"BYPASS DETECTED! ACCESS DENIED."]));
}

// 2. DEVICE LOCK: Check if IP/Browser matches
$current_fp = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
if ($data['fp'] !== $current_fp) {
    die(json_encode(["status"=>"error", "msg"=>"DEVICE_MISMATCH_BYPASS_DETECTED"]));
}

// --- 🚀 PANEL LOGIC (HAMMAD CORE) ---
$username = "Keygen"; 
$pass = "keygen@hammad";
$base_url = "https://hammad.myvippanel.shop";
$cookie = dirname(__FILE__) . '/tokens/session.txt';

function call_p($url, $p = null) {
    global $cookie;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_FOLLOWLOCATION => 1,
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_TIMEOUT => 20
    ]);
    if($p){
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($p));
    }
    $r = curl_exec($ch);
    curl_close($ch);
    return $r;
}

// Dashboard Check & Login
$dash = call_p("$base_url/dashboard");
if (strpos($dash, 'login') !== false || empty($dash)) {
    $lp = call_p("$base_url/login");
    preg_match('/name="csrf_test_name" value="([^"]+)"/', $lp, $c1);
    call_p("$base_url/login", [
        'csrf_test_name' => $c1[1] ?? '',
        'username' => $username,
        'password' => $pass,
        'login' => 'submit'
    ]);
}

// Key Generation
$gp = call_p("$base_url/keys/generate");
preg_match('/name="csrf_test_name" value="([^"]+)"/', $gp, $c2);
$res = call_p("$base_url/keys/generate", [
    'csrf_test_name' => $c2[1] ?? '',
    'game' => 'FREEFIRE',
    'max_devices' => '1',
    'duration' => '2',
    'loopcount' => '1',
    'generate_license' => 'Generate License'
]);

// Extracting Key
preg_match('/id="mytext"[^>]*>([^<]+)<\/textarea>/i', $res, $m);
$key = trim($m[1] ?? '');

if ($key) {
    echo json_encode(["status" => "success", "key" => strtoupper($key)]);
} else {
    // Balance ya Panel down hone par error
    echo json_encode(["status" => "error", "msg" => "PANEL_ERROR: CHECK_CREDENTIALS_OR_BALANCE"]);
}
?>
