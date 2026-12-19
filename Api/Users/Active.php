<?php
require_once '../../Controllers/Connections.php';
require_once '../../Controllers/Sessions.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_Login === null || $conn === null) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập.']);
    exit;
}
$stmt = $conn->prepare('UPDATE account SET active = 1, vnd = vnd - 10000 WHERE id = ? AND active IN (0, -1) AND vnd >= 10000');
$stmt->execute([(int)$_Id]);
echo json_encode($stmt->rowCount() === 1
    ? ['success' => true, 'message' => 'Kích hoạt thành công.']
    : ['success' => false, 'message' => 'Tài khoản đã kích hoạt hoặc số dư không đủ.']);
