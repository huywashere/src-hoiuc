CREATE TABLE IF NOT EXISTS apipay_orders (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    account_id BIGINT UNSIGNED NOT NULL,
    amount BIGINT UNSIGNED NOT NULL,
    content VARCHAR(140) NOT NULL,
    bank_public_id VARCHAR(80) NOT NULL,
    payment_public_id VARCHAR(80) DEFAULT NULL,
    pay_url VARCHAR(500) DEFAULT NULL,
    transaction_id VARCHAR(100) DEFAULT NULL,
    status ENUM('PENDING', 'COMPLETED', 'FAILED') NOT NULL DEFAULT 'PENDING',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME DEFAULT NULL,
    UNIQUE KEY uq_apipay_content (content),
    UNIQUE KEY uq_apipay_payment (payment_public_id),
    UNIQUE KEY uq_apipay_transaction (transaction_id),
    KEY idx_apipay_account (account_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
