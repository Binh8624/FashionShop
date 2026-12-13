<?php
// Cấu hình chung của ứng dụng (không chứa mật khẩu)

date_default_timezone_set('Asia/Ho_Chi_Minh');

define('SHIPPING_FEE', 30000);        // Phí vận chuyển cố định (đồng)
define('FREE_SHIP_FROM', 500000);     // Đơn từ mức này được miễn phí vận chuyển
define('PER_PAGE', 12);               // Số sản phẩm mỗi trang
define('ADMIN_PER_PAGE', 10);         // Số dòng mỗi trang trong trang quản trị

define('UPLOAD_DIR', __DIR__ . '/../public/uploads/products/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2MB
