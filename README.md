# FashionShop – Website bán quần áo (PHP thuần, MVC)

Dự án 1 – Trần Thanh Bình (PH61165), lớp WEB2041, FPT Polytechnic.

## Công nghệ
PHP 8 (MVC tự viết, không framework), MySQL + PDO, Bootstrap 5 (CDN), Laragon.

## Chức năng
- Khách: trang chủ, danh sách/chi tiết sản phẩm, danh mục, tìm kiếm, lọc (danh mục, giá, size, màu), phân trang.
- Tài khoản: đăng ký, đăng nhập, đăng xuất, hồ sơ, đổi mật khẩu, phân quyền.
- Giỏ hàng, thanh toán (COD hoặc thanh toán mô phỏng – không cổng thật, không lưu thẻ), mã giảm giá, lịch sử/hủy đơn, đánh giá sản phẩm.
- Admin: dashboard + doanh thu, quản lý sản phẩm (biến thể size/màu/tồn kho, upload ảnh), danh mục, size, màu, đơn hàng, người dùng, mã giảm giá, đánh giá.

## Cài đặt trên Laragon
1. Chép thư mục `FashionShop` vào `C:\laragon\www\`.
2. Bật Apache + MySQL. Mở phpMyAdmin (hoặc HeidiSQL) tạo/import:
   - `database/fashion_shop.sql` (cấu trúc; có `DROP TABLE`, chỉ import vào DB thử nghiệm)
   - `database/seed_data.sql` (dữ liệu mẫu và tài khoản demo)
3. Kiểm tra `config/database.php` (mặc định host `127.0.0.1`, user `root`, mật khẩu rỗng). Có thể đặt biến môi trường `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`; không commit mật khẩu.
4. Truy cập `http://fashionshop.test/` (Laragon tự tạo virtual host) hoặc `http://localhost/FashionShop/`. Cần bật `mod_rewrite`.
5. Đảm bảo `public/uploads/products/` ghi được.

## Tài khoản demo (chỉ dùng thử nghiệm)
| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | admin@fashionshop.local | Admin@123 |
| Khách | khach@fashionshop.local | Khach@123 |

Trang quản trị: `/admin/login`. Khách hàng không vào được khu vực admin (trả 403/chuyển hướng).

## Cấu trúc
`public/` điểm vào, CSS, upload · `core/` Router, Controller, Model, Auth · `app/controllers`, `app/models`, `app/views` · `routes/web.php` · `config/` · `database/`.

## Hạn chế
- Thanh toán chỉ mô phỏng.
- Bảng `addresses`, `review_images` có trong DB nhưng chưa dùng.
- Chưa có quên mật khẩu qua email, chưa có kiểm thử tự động (PHPUnit).
- Đã kiểm thử bằng script trên SQLite + PHP built-in server; chưa chạy thực tế trên MySQL/Laragon của tác giả.
