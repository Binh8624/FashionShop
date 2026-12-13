<?php
// Các hàm hỗ trợ dùng chung trong View và Controller

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = '/'): string
{
    return APP_BASE_URL . $path;
}

function asset(string $path): string
{
    return ASSET_URL . '/' . ltrim($path, '/');
}

function money($number): string
{
    return number_format((float) $number, 0, ',', '.') . ' ₫';
}

// ---------- CSRF ----------
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

// ---------- Thông báo (flash) ----------
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function pull_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ---------- Giá ----------
// Giá bán thực tế: nếu có giá khuyến mãi hợp lệ thì dùng giá khuyến mãi
function effective_price(array $product): float
{
    $price = (float) $product['price'];
    $sale = isset($product['sale_price']) ? (float) $product['sale_price'] : 0;
    return ($sale > 0 && $sale < $price) ? $sale : $price;
}

// ---------- Hình ảnh ----------
function product_image_url(?string $path): ?string
{
    if (empty($path)) {
        return null;
    }
    return asset($path);
}

// ---------- Chuỗi ----------
function slugify(string $text): string
{
    $from = 'àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ';
    $to   = 'aaaaaaaaaaaaaaaaaeeeeeeeeeeeiiiiioooooooooooooooooouuuuuuuuuuuyyyyyd';
    $map = [];
    $f = preg_split('//u', $from, -1, PREG_SPLIT_NO_EMPTY);
    $t = str_split($to);
    foreach ($f as $i => $ch) {
        $map[$ch] = $t[$i];
        $map[mb_strtoupper($ch, 'UTF-8')] = $t[$i];
    }
    $text = strtr($text, $map);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'san-pham';
}

// ---------- Nhãn trạng thái ----------
function order_status_label(string $s): string
{
    return [
        'pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành', 'cancelled' => 'Đã hủy',
    ][$s] ?? $s;
}

function order_status_class(string $s): string
{
    return [
        'pending' => 'bg-warning text-dark', 'confirmed' => 'bg-info text-dark', 'shipping' => 'bg-primary',
        'completed' => 'bg-success', 'cancelled' => 'bg-secondary',
    ][$s] ?? 'bg-secondary';
}

function payment_status_label(string $s): string
{
    return [
        'pending' => 'Chưa thanh toán', 'paid' => 'Đã thanh toán',
        'failed' => 'Thanh toán thất bại', 'refunded' => 'Đã hoàn tiền',
    ][$s] ?? $s;
}

function payment_method_label(string $s): string
{
    return ['cod' => 'Thanh toán khi nhận hàng (COD)', 'mock' => 'Thanh toán mô phỏng'][$s] ?? $s;
}

function gender_label(string $s): string
{
    return ['male' => 'Nam', 'female' => 'Nữ', 'unisex' => 'Unisex'][$s] ?? $s;
}

function product_status_label(string $s): string
{
    return ['active' => 'Đang bán', 'inactive' => 'Đang ẩn', 'out_of_stock' => 'Hết hàng'][$s] ?? $s;
}

// ---------- View phụ ----------
function partial(string $name, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require __DIR__ . '/../app/views/partials/' . $name . '.php';
}

// Tạo query string từ $_GET hiện tại và ghi đè một số tham số (dùng cho phân trang, lọc)
function query_with(array $changes): string
{
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return http_build_query($params);
}

// Số lượng sản phẩm trong giỏ (hiển thị trên menu)
function cart_count(): int
{
    if (!Auth::check()) {
        return 0;
    }
    static $count = null;
    if ($count === null) {
        $count = (new CartModel())->countItems(Auth::id());
    }
    return $count;
}
