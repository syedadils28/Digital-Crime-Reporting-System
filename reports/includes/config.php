<?php
$con = mysqli_connect("localhost","root","","crms");
if(!$con){
    die("Connection failed: ".mysqli_connect_error());
}
session_start();

if (!defined('CRMS_CIPHER_KEY')) {
    define('CRMS_CIPHER_KEY', hash('sha256', 'CRMS_Sh1v@m0gg@_2026_SecureKey', true));
}

function crms_encrypt_pwd($plain) {
    if ($plain === '' || $plain === null) return null;
    $iv = random_bytes(16);
    $cipher = openssl_encrypt($plain, 'AES-256-CBC', CRMS_CIPHER_KEY, OPENSSL_RAW_DATA, $iv);
    return $cipher !== false ? base64_encode($iv . $cipher) : null;
}

function crms_decrypt_pwd($enc) {
    if (empty($enc)) return null;
    $raw = base64_decode($enc, true);
    if ($raw === false || strlen($raw) <= 16) return null;
    $iv = substr($raw, 0, 16);
    $cipher = substr($raw, 16);
    $plain = openssl_decrypt($cipher, 'AES-256-CBC', CRMS_CIPHER_KEY, OPENSSL_RAW_DATA, $iv);
    return $plain !== false ? $plain : null;
}
?>
