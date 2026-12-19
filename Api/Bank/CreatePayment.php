<?php
require_once '../../Controllers/Connections.php';
require_once '../../Controllers/Sessions.php';
require_once '../../Controllers/ApiPay.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}
if ($conn === null || $_Login === null) {
    http_response_code(503);
    echo json_encode(['error' => 'Nạp tiền chưa khả dụng.']);
    exit;
}
if (empty($_SESSION['payment_csrf']) || !is_string($_POST['csrf'] ?? null)
    || !hash_equals($_SESSION['payment_csrf'], $_POST['csrf'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Phiên không hợp lệ.']);
    exit;
}
$amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT);
if (!in_array($amount, [20000, 50000, 100000, 200000, 500000, 1000000, 2000000], true)) {
    http_response_code(422);
    echo json_encode(['error' => 'Số tiền không hợp lệ.']);
    exit;
}
$config = apipayConfig();
if ($config['accessKey'] === '' || $config['secretKey'] === '' || $config['webhookSecret'] === '') {
    http_response_code(503);
    echo json_encode(['error' => 'ApiPay chưa được cấu hình.']);
    exit;
}

$content = 'NRO2' . strtoupper(bin2hex(random_bytes(8)));
try {
    $stmt = $conn->prepare("INSERT INTO apipay_orders (account_id, amount, content, bank_public_id, status)
        VALUES (?, ?, ?, ?, 'PENDING')");
    $stmt->execute([(int)$_Id, $amount, $content, $config['bankPublicId']]);
    $orderId = (int)$conn->lastInsertId();
    $payment = apipayCreateRequest($config, $amount, $content);
    if ((string)$payment['amount'] !== (string)$amount || (string)$payment['content'] !== $content) {
        throw new RuntimeException('ApiPay trả về yêu cầu không khớp.');
    }
    $stmt = $conn->prepare('UPDATE apipay_orders SET payment_public_id = ?, pay_url = ? WHERE id = ?');
    $stmt->execute([$payment['publicId'], $payment['payUrl'], $orderId]);
    echo json_encode(['payUrl' => $payment['payUrl']], JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    if (!empty($orderId)) {
        $conn->prepare("UPDATE apipay_orders SET status = 'FAILED' WHERE id = ? AND status = 'PENDING'")->execute([$orderId]);
    }
    error_log('ApiPay create payment failed: ' . $e->getMessage());
    http_response_code(502);
    echo json_encode(['error' => 'Không tạo được yêu cầu thanh toán. Vui lòng thử lại.']);
}
