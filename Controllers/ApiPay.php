<?php

function apipayConfig(): array
{
    return [
        'accessKey' => getenv('APIPAY_ACCESS_KEY') ?: '',
        'secretKey' => getenv('APIPAY_SECRET_KEY') ?: '',
        'webhookSecret' => getenv('APIPAY_WEBHOOK_SECRET') ?: '',
        'bankPublicId' => 'cmx5odshf04hs01rxbi4qsxaz',
    ];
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
