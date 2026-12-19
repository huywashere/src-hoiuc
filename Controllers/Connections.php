<?php
$databaseConfig = [
    'ip' => getenv('NRO_DB_HOST') ?: '127.0.0.1',
    'dbname' => getenv('NRO_DB_NAME') ?: 'game',
    'user' => getenv('NRO_DB_USER') ?: 'game_web',
    'pass' => getenv('NRO_DB_PASSWORD') ?: ''
];

// Set time zone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Function to establish a database connection
function getDatabaseConnection($connConfig)
{
    try {
        $dsn = "mysql:host={$connConfig['ip']};dbname={$connConfig['dbname']};charset=utf8mb4";
        $conn = new PDO($dsn, $connConfig['user'], $connConfig['pass']);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        error_log('Database connection unavailable: ' . $e->getMessage());
        return null;
    }
}

$conn = getDatabaseConnection($databaseConfig);
if ($conn === null && preg_match('~^/(?:Auth|Users|Api|Bank)/|^/Others/Top(?:/|$)|^/Pages/(?:Auth|Users)/|^/Pages/Others/Top\.php~i', $_SERVER['REQUEST_URI'] ?? '')) {
    http_response_code(503);
    echo '<!doctype html><html lang="vi"><meta charset="utf-8"><title>Tạm chưa khả dụng</title><body style="font:16px Arial;max-width:680px;margin:12vh auto;padding:24px"><h1>Chức năng tạm chưa khả dụng</h1><p>Trang thông tin vẫn xem được. Tài khoản, bảng xếp hạng và nạp tiền sẽ hoạt động khi kết nối dữ liệu game.</p><p><a href="/">Về trang chủ</a></p></body></html>';
    exit;
}
