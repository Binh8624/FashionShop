<?php

// Cấu hình đường dẫn
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

// Kết nối database
require_once __DIR__ . '/../config/database.php';

// Nạp các thành phần MVC
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../app/controllers/HomeController.php';

// Kiểm tra kết nối database
$database = new Database();
$database->connect();

// Nạp danh sách Routes
$routes = require_once __DIR__ . '/../routes/web.php';

// Lấy URL hiện tại
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = BASE_URL;

if ($basePath !== '' && strpos($url, $basePath) === 0) {
    $url = substr($url, strlen($basePath));
}

$url = '/' . trim($url, '/');

if ($url === '/') {
    $url = '/';
}

// Kiểm tra Route
if (isset($routes[$url])) {
    [$controller, $method] = $routes[$url];

    $object = new $controller();
    $object->$method();
} else {
    http_response_code(404);
    echo "404 - Không tìm thấy trang!";
}