<?php

function apipayConfig(): array
{
    return [
        'accessKey' => getenv('APIPAY_ACCESS_KEY') ?: '',
        'secretKey' => getenv('APIPAY_SECRET_KEY') ?: '',
        'webhookSecret' => getenv('APIPAY_WEBHOOK_SECRET') ?: '',
        'bankPublicId' => 'cmx5odshf04hs01rxbi4qsxaz',
        'telegramBotToken' => getenv('NRO_BANK_NOTI_BOT_TOKEN') ?: '',
        'telegramChatIds' => ['5320315719', '6674275485'],
    ];
}

function apipayNotifyTelegram(array $config, array $transaction): bool
{
    $token = $config['telegramBotToken'];
    if ($token === '' || !preg_match('/^\d+:[A-Za-z0-9_-]+$/', $token)) {
        return false;
    }
    $transactionId = (string)($transaction['transactionId'] ?? $transaction['publicId'] ?? '');
    if ($transactionId === '' || strlen($transactionId) > 100) {
        return false;
    }
    $stateFile = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'apipay-telegram-sent.log';
    $handle = fopen($stateFile, 'c+');
    if ($handle === false || !flock($handle, LOCK_EX)) {
        if ($handle !== false) fclose($handle);
        return false;
    }
    try {
        $sent = [];
        rewind($handle);
        while (($line = fgets($handle)) !== false) {
            $sent[trim($line)] = true;
        }
        $amount = (int)$transaction['amount'];
        $content = trim((string)($transaction['content'] ?? ''));
        $message = "NRO 2 - tiền vào ngân hàng\n"
            . 'Số tiền: ' . number_format($amount, 0, ',', '.') . " đ\n"
            . 'Mã giao dịch: ' . $transactionId . "\n"
            . 'Nội dung: ' . $content;
        $allSent = true;
        foreach ($config['telegramChatIds'] as $chatId) {
            $key = $transactionId . '|' . $chatId;
            if (isset($sent[$key])) continue;
            $request = curl_init('https://api.telegram.org/bot' . $token . '/sendMessage');
            curl_setopt_array($request, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query([
                    'chat_id' => $chatId,
                    'text' => $message,
                ]),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
            ]);
            $response = curl_exec($request);
            $status = curl_getinfo($request, CURLINFO_HTTP_CODE);
            curl_close($request);
            $result = $response === false ? null : json_decode($response, true);
            if ($status !== 200 || !($result['ok'] ?? false)) {
                $allSent = false;
                continue;
            }
            fseek($handle, 0, SEEK_END);
            fwrite($handle, $key . PHP_EOL);
            fflush($handle);
            $sent[$key] = true;
        }
        return $allSent;
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function apipaySignatureValid(string $body, string $signature, string $secret): bool
{
    return $secret !== ''
        && preg_match('/^[a-f0-9]{64}$/i', $signature) === 1
        && hash_equals(hash_hmac('sha256', $body, $secret), strtolower($signature));
}

function apipayCreateRequest(array $config, int $amount, string $content): array
{
    if ($config['accessKey'] === '' || $config['secretKey'] === '') {
        throw new RuntimeException('ApiPay API chưa được cấu hình.');
    }
    $body = json_encode([
        'bankPublicId' => $config['bankPublicId'],
        'amount' => (string)$amount,
        'content' => $content,
        'title' => 'Nap tien NRO 2',
    ], JSON_THROW_ON_ERROR);
    $request = curl_init('https://app.apipay.vn/v1/client/payment-requests');
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . base64_encode($config['accessKey'] . ':' . $config['secretKey']),
            'Content-Type: application/json',
        ],
    ]);
    $response = curl_exec($request);
    $status = curl_getinfo($request, CURLINFO_HTTP_CODE);
    curl_close($request);
    $data = $response === false ? null : json_decode($response, true);
    if ($status !== 201 || !is_array($data['data'] ?? null)
        || empty($data['data']['publicId']) || empty($data['data']['payUrl'])) {
        throw new RuntimeException('Không tạo được yêu cầu thanh toán ApiPay.');
    }
    return $data['data'];
}
