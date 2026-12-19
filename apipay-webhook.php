<?php
require_once __DIR__ . '/Controllers/ApiPay.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}
$config = apipayConfig();
if ($config['webhookSecret'] === '') {
    http_response_code(503);
    echo json_encode(['error' => 'Webhook chưa được cấu hình.']);
    exit;
}
$rawBody = file_get_contents('php://input');
if (!apipaySignatureValid($rawBody, $_SERVER['HTTP_APIPAY_SIGNATURE'] ?? '', $config['webhookSecret'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Chữ ký không hợp lệ.']);
    exit;
}
$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    http_response_code(400);
    exit;
}
if (!empty($payload['sandbox'])) {
    http_response_code(200);
    echo json_encode(['received' => true, 'credited' => false]);
    exit;
}
if (($payload['event'] ?? '') === 'transaction.in') {
    $transaction = $payload['data'] ?? [];
    $amount = filter_var($transaction['amount'] ?? null, FILTER_VALIDATE_INT);
    if (!is_array($transaction) || $amount === false || $amount <= 0
        || ($transaction['type'] ?? '') !== 'IN'
        || (string)($transaction['bankAccountPublicId'] ?? '') !== $config['bankPublicId']) {
        http_response_code(422);
        exit;
    }
    if (!apipayNotifyTelegram($config, $transaction)) {
        http_response_code(503);
        echo json_encode(['error' => 'Chưa gửi được thông báo Telegram.']);
        exit;
    }
    echo json_encode(['received' => true, 'notified' => true]);
    exit;
}
if (($payload['event'] ?? '') !== 'payment_request.completed') {
    echo json_encode(['received' => true, 'credited' => false]);
    exit;
}
require_once __DIR__ . '/Controllers/Connections.php';
if ($conn === null) {
    http_response_code(503);
    exit;
}
$payment = $payload['data']['paymentRequest'] ?? [];
$transaction = $payload['data']['transaction'] ?? [];
$publicId = (string)($payment['publicId'] ?? '');
$transactionId = (string)($transaction['transactionId'] ?? $transaction['publicId'] ?? '');
$amount = filter_var($payment['amount'] ?? null, FILTER_VALIDATE_INT);
if ($publicId === '' || $transactionId === '' || $amount === false || $amount <= 0
    || ($payment['status'] ?? '') !== 'COMPLETED'
    || ($transaction['type'] ?? '') !== 'IN'
    || (string)($transaction['amount'] ?? '') !== (string)$amount
    || (string)($transaction['bankAccountPublicId'] ?? '') !== $config['bankPublicId']) {
    http_response_code(422);
    exit;
}
try {
    $conn->beginTransaction();
    $stmt = $conn->prepare('SELECT * FROM apipay_orders WHERE payment_public_id = ? FOR UPDATE');
    $stmt->execute([$publicId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$order || (int)$order['amount'] !== $amount
        || $order['content'] !== (string)($payment['content'] ?? '')
        || $order['bank_public_id'] !== $config['bankPublicId']) {
        $conn->rollBack();
        http_response_code(422);
        exit;
    }
    if ($order['status'] === 'COMPLETED') {
        $conn->commit();
        echo json_encode(['received' => true, 'credited' => false]);
        exit;
    }
    if ($order['status'] !== 'PENDING') {
        $conn->rollBack();
        http_response_code(409);
        exit;
    }
    $stmt = $conn->prepare('UPDATE account SET vnd = vnd + ?, tongnap = tongnap + ?, tongnaptuan = tongnaptuan + ? WHERE id = ?');
    $stmt->execute([$amount, $amount, $amount, (int)$order['account_id']]);
    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException('Account missing');
    }
    $stmt = $conn->prepare('INSERT INTO atm_lichsu (user_nap, magiaodich, thoigian, sotien, status, benAccountName, accountNo, bankName)
        VALUES (?, ?, ?, ?, 1, ?, ?, ?)');
    $stmt->execute([
        (int)$order['account_id'],
        $transactionId,
        date('d/m/Y H:i:s'),
        $amount,
        (string)($transaction['accountName'] ?? ''),
        (string)($transaction['accountNumber'] ?? ''),
        'MBBank',
    ]);
    $stmt = $conn->prepare("UPDATE apipay_orders SET status = 'COMPLETED', transaction_id = ?, completed_at = NOW() WHERE id = ?");
    $stmt->execute([$transactionId, (int)$order['id']]);
    $conn->commit();
    echo json_encode(['received' => true, 'credited' => true]);
} catch (Throwable $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    error_log('ApiPay webhook failed: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode(['error' => 'Chưa xử lý được giao dịch.']);
}
