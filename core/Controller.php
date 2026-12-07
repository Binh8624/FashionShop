<?php
declare(strict_types=1);

class Controller
{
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
}
