<?php
declare(strict_types=1);

class Controller
{
<<<<<<< HEAD
    // Mọi request POST đều được kiểm tra CSRF token
    public function __construct()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $sent = $_POST['csrf_token'] ?? '';
            if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
                http_response_code(419);
                echo '<h1>Phiên làm việc không hợp lệ</h1><p>Vui lòng quay lại trang trước, tải lại trang và thử lại.</p>';
                exit;
            }
        }
    }

=======
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
    protected function view(string $path, array $data = [], string $layout = 'layouts/main'): void
    {
        $viewFile = __DIR__ . '/../app/views/' . $path . '.php';
        $layoutFile = __DIR__ . '/../app/views/' . $layout . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            throw new RuntimeException('Không tìm thấy View: ' . $path);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if (is_file($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }
<<<<<<< HEAD

    protected function adminView(string $path, array $data = []): void
    {
        $this->view($path, $data, 'layouts/admin');
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function input(string $key, string $default = ''): string
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }

    protected function intInput(string $key, int $default = 0): int
    {
        return (int) $this->input($key, (string) $default);
    }

    // Yêu cầu đăng nhập; nếu chưa thì chuyển sang trang đăng nhập
    protected function requireLogin(): array
    {
        if (!Auth::check()) {
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                $uri = $_SERVER['REQUEST_URI'] ?? '/';
                $_SESSION['after_login'] = substr($uri, strlen(APP_BASE_URL)) ?: '/';
            }
            flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
            $this->redirect('/login');
        }
        return Auth::user();
    }

    // Chỉ quản trị viên mới được vào
    protected function requireAdmin(): array
    {
        if (!Auth::check()) {
            flash('warning', 'Vui lòng đăng nhập tài khoản quản trị.');
            $this->redirect('/admin/login');
        }
        if (!Auth::isAdmin()) {
            $this->forbidden();
        }
        return Auth::user();
    }

    protected function forbidden(): void
    {
        http_response_code(403);
        require __DIR__ . '/../app/views/errors/403.php';
        exit;
    }

    protected function notFound(): void
    {
        http_response_code(404);
        require __DIR__ . '/../app/views/errors/404.php';
        exit;
    }
=======
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
}
