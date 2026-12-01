<?php

class Controller {

    // Hiển thị View
    public function view($path, $data = []) {
        extract($data);

        $file = __DIR__ . '/../app/views/' . $path . '.php';

        if (file_exists($file)) {
            require_once $file;
        } else {
            die("Không tìm thấy View: " . $path);
        }
    }
}