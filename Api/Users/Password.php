<?php
require_once '../../Controllers/Connections.php';
require_once '../../Controllers/Sessions.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $_Login === null || $conn === null) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập.']);
    exit;
}
$data = json_decode(file_get_contents('php://input'), true);
$old = (string)($data['current_password'] ?? '');
$new = (string)($data['newpassword'] ?? '');
if ($new !== (string)($data['newpassword_confirm'] ?? '') || !preg_match('/^[a-z0-9_]{3,100}$/', $new) || $new === $old) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Mật khẩu mới không hợp lệ.']);
    exit;
}
$stmt = $conn->prepare('UPDATE account SET password = ? WHERE id = ? AND password = ?');
$stmt->execute([$new, (int)$_Id, $old]);
echo json_encode($stmt->rowCount() === 1
    ? ['success' => true, 'message' => 'Đổi mật khẩu thành công.']
    : ['success' => false, 'message' => 'Mật khẩu hiện tại không đúng.']);
