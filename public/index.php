<?php
declare(strict_types=1);

<<<<<<< HEAD
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

=======
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
$scriptDirectory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if (str_ends_with($scriptDirectory, '/public')) {
    $scriptDirectory = substr($scriptDirectory, 0, -7);
}
define('APP_BASE_URL', $scriptDirectory === '/' ? '' : $scriptDirectory);
define('ASSET_URL', APP_BASE_URL . '/public');

require_once __DIR__ . '/../config/database.php';
<<<<<<< HEAD
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';

// Tự động nạp Controller và Model theo tên class
spl_autoload_register(function (string $class): void {
    foreach (['controllers', 'controllers/admin', 'models'] as $folder) {
        $file = __DIR__ . '/../app/' . $folder . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
=======
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc

try {
    $router = require __DIR__ . '/../routes/web.php';
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
<<<<<<< HEAD
    require __DIR__ . '/../app/views/errors/500.php';
=======
    echo '<h1>Đã xảy ra lỗi</h1><p>Vui lòng kiểm tra cấu hình hoặc nhật ký lỗi của máy chủ.</p>';
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
}
