# src-hoiuc

Website PHP cho máy chủ Ngọc Rồng. Cần PHP với `pdo_mysql`, `mysqli`, MySQL/MariaDB và Apache với `mod_rewrite` để chạy đầy đủ.

Các thiết lập chính nằm trong `Controllers/Connections.php`, `Controllers/Configs.php` và `connect.php`. Dự án hiện không kèm bản sao cơ sở dữ liệu `nro`.

## Nạp ngân hàng qua ApiPay

Luồng thanh toán dùng Payment Requests của ApiPay và webhook `payment_request.completed`. Mức cộng vào tài khoản là x1. Trước khi bật cần:

1. Kết nối database game có bảng `account` với các cột `id`, `vnd`, `tongnap`, `tongnaptuan`, và bảng `atm_lichsu` theo source cũ. Chạy [database/apipay_orders.sql](database/apipay_orders.sql).
2. Cấu hình `APIPAY_ACCESS_KEY`, `APIPAY_SECRET_KEY`, `APIPAY_WEBHOOK_SECRET` trong môi trường PHP trên máy chủ. Không lưu các khóa này trong Git hay thư mục web.
3. Trong ApiPay, bật sự kiện `payment_request.completed` cho webhook `https://nro2.online/apipay-webhook.php`. Tài khoản ngân hàng đã chọn dùng public ID `cmx5odshf04hs01rxbi4qsxaz`.
4. Kiểm tra bằng sandbox trước khi nhận tiền thật. Nếu database hoặc khóa chưa sẵn sàng, trang nạp tiền vẫn đóng và webhook trả lỗi thay vì xác nhận giả.

Webhook `transaction.in` gửi thông báo tiền vào tới hai Telegram chat ID `5320315719` và `6674275485` qua bot `@nro_bank_noti_bot`. Đặt token của bot trong biến môi trường `NRO_BANK_NOTI_BOT_TOKEN` trên máy chủ; token không được đưa vào Git. Người nhận cần mở chat với bot và bấm Start. Mã giao dịch đã gửi được lưu theo từng chat ngoài thư mục web để tránh thông báo trùng khi ApiPay thử lại.
