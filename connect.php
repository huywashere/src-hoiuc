<?php
$ip_sv = getenv('NRO_DB_HOST') ?: '127.0.0.1';
$dbname_sv = getenv('NRO_DB_NAME') ?: 'game';
$user_sv = getenv('NRO_DB_USER') ?: 'game_web';
$pass_sv = getenv('NRO_DB_PASSWORD') ?: '';
$_domain = "https://nro2.online/";
//GMT +7
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Create connection
$conn = new mysqli($ip_sv, $user_sv, $pass_sv, $dbname_sv);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
