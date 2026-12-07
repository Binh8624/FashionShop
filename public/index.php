<?php
declare(strict_types=1);

$scriptDirectory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if (str_ends_with($scriptDirectory, '/public')) {
    $scriptDirectory = substr($scriptDirectory, 0, -7);
}
define('APP_BASE_URL', $scriptDirectory === '/' ? '' : $scriptDirectory);
define('ASSET_URL', APP_BASE_URL . '/public');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';

try {
    $router = require __DIR__ . '/../routes/web.php';
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    error_log((string) $e);
    http_response_code(500);
    echo '<h1>Đã xảy ra lỗi</h1><p>Vui lòng kiểm tra cấu hình hoặc nhật ký lỗi của máy chủ.</p>';
}
