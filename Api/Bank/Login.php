<?php
// Legacy direct bank login is disabled. ApiPay handles bank notifications.
http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
echo 'Legacy bank login is disabled.';
