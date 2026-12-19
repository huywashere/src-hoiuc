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
$amount = filter_var($data['vnd_amount'] ?? null, FILTER_VALIDATE_INT);
$prices = [10000 => 50, 20000 => 100, 30000 => 150, 50000 => 250,
    100000 => 500, 200000 => 1000, 500000 => 2500, 1000000 => 5000, 2000000 => 10000];
if ($amount === false || !isset($prices[$amount])) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Mức đổi không hợp lệ.']);
    exit;
}
$stmt = $conn->prepare('UPDATE account SET vnd = vnd - ?, thoi_vang = thoi_vang + ? WHERE id = ? AND vnd >= ?');
$stmt->execute([$amount, $prices[$amount], (int)$_Id, $amount]);
echo json_encode($stmt->rowCount() === 1
    ? ['success' => true, 'message' => 'Đổi thành công ' . $prices[$amount] . ' thỏi vàng.']
    : ['success' => false, 'message' => 'Số dư không đủ.']);
