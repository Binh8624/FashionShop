<?php
// Quản lý đăng nhập bằng Session

class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    // Lấy người dùng hiện tại từ database (mỗi request chỉ truy vấn 1 lần).
    // Nhờ vậy khi admin khóa tài khoản hoặc đổi quyền thì có hiệu lực ngay.
    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            if (!empty($_SESSION['user_id'])) {
                $user = (new UserModel())->findById((int) $_SESSION['user_id']);
                if ($user && $user['status'] === 'active') {
                    self::$user = $user;
                } else {
                    unset($_SESSION['user_id']);
                }
            }
        }
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): int
    {
        return (int) (self::user()['id'] ?? 0);
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        self::$user = $user;
        self::$loaded = true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['coupon_code'], $_SESSION['after_login']);
        session_regenerate_id(true);
        self::$user = null;
        self::$loaded = true;
    }
}
