# FashionShop – hoàn thiện bước 1, 2, 3

## Công nghệ
- PHP 8.2, PHP OOP theo mô hình MVC
- MySQL, PDO
- Bootstrap 5.3.3 và CSS riêng
- Môi trường chạy: Laragon

## Bước 1 – MVC
- `public/index.php`: điểm vào ứng dụng.
- `core/Router.php`: đăng ký và điều phối GET/POST route.
- `core/Controller.php`: nạp View và Layout.
- `app/controllers/`: xử lý yêu cầu.
- `app/models/`: nơi đặt Model ở các bước sau.
- `app/views/`: giao diện.
- `routes/web.php`: khai báo route.

## Bước 2 – Database
1. Mở Laragon và bật Apache, MySQL.
2. Mở phpMyAdmin.
3. Chọn Import và nhập `database/fashion_shop.sql`.
4. Cấu hình tài khoản trong `config/database.php` nếu khác mặc định.

Lưu ý: file SQL có lệnh DROP TABLE để tạo lại schema sạch. Chỉ import vào database thử nghiệm mới; không import vào database đang có dữ liệu cần giữ.

## Bước 3 – Giao diện
- Layout dùng chung: `app/views/layouts/main.php`.
- Trang chủ: `app/views/home/index.php`.
- CSS: `public/css/style.css`.
- Bootstrap được nạp qua CDN, cần Internet khi tải trang.

## Chạy thử
Đặt thư mục `FashionShop` trong `C:\laragon\www\FashionShop`, bật Apache rồi truy cập:
`http://localhost/FashionShop/`

Nếu Apache không bật rewrite hoặc không đọc `.htaccess`, bật `mod_rewrite` và `AllowOverride All`. Ưu tiên truy cập qua `http://localhost/FashionShop/` để giữ đúng đường dẫn asset và route.
