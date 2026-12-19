<?php
include '../../Controllers/Header.php';
require_once '../../Controllers/ApiPay.php';
$_SESSION['payment_csrf'] = bin2hex(random_bytes(32));
$apipay = apipayConfig();
$paymentReady = $apipay['accessKey'] !== '' && $apipay['secretKey'] !== '' && $apipay['webhookSecret'] !== '';
?>
<div class="card">
    <div class="card-body">
        <h4>Nạp tiền qua ngân hàng</h4>
        <?php if (!$paymentReady): ?>
            <div class="alert alert-warning">Nạp tiền đang được cấu hình. Vui lòng quay lại sau.</div>
        <?php else: ?>
            <p>Mỗi lần nạp sẽ có một mã QR và nội dung chuyển khoản riêng. Số tiền được cộng vào tài khoản theo tỉ lệ x1 sau khi ngân hàng xác nhận.</p>
            <form id="apipay-form">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['payment_csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="apipay-amount" class="form-label">Chọn số tiền</label>
                <select id="apipay-amount" name="amount" class="form-select mb-3" required>
                    <option value="20000">20.000 đ</option>
                    <option value="50000">50.000 đ</option>
                    <option value="100000">100.000 đ</option>
                    <option value="200000">200.000 đ</option>
                    <option value="500000">500.000 đ</option>
                    <option value="1000000">1.000.000 đ</option>
                    <option value="2000000">2.000.000 đ</option>
                </select>
                <button type="submit" class="btn btn-primary">Tạo mã QR thanh toán</button>
            </form>
            <p id="apipay-message" class="mt-3" role="status"></p>
            <script>
            document.getElementById('apipay-form').addEventListener('submit', async function (event) {
                event.preventDefault();
                const button = this.querySelector('button');
                const message = document.getElementById('apipay-message');
                button.disabled = true;
                message.textContent = 'Đang tạo yêu cầu thanh toán...';
                try {
                    const response = await fetch('/Api/Bank/CreatePayment.php', {
                        method: 'POST',
                        body: new FormData(this),
                        credentials: 'same-origin'
                    });
                    const data = await response.json();
                    if (!response.ok || !data.payUrl) throw new Error(data.error || 'Không tạo được mã QR.');
                    const url = new URL(data.payUrl);
                    if (url.protocol !== 'https:' || url.hostname !== 'pay.apipay.vn') throw new Error('Liên kết thanh toán không hợp lệ.');
                    window.location.assign(url.href);
                } catch (error) {
                    message.textContent = error.message;
                    button.disabled = false;
                }
            });
            </script>
        <?php endif; ?>
    </div>
</div>
<?php include '../../Controllers/Footer.php'; ?>
