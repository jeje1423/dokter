<?php
/**
 * Kelas Base Controller
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class Controller {
    protected function view(string $viewName, array $data = []): void {
        extract($data);
        $viewFile = __DIR__ . "/../views/{$viewName}.php";
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            http_response_code(404);
            echo "View [{$viewName}] tidak ditemukan.";
        }
    }

    protected function redirect(string $url): void {
        $config = require __DIR__ . '/../config/app.php';
        header("Location: {$config['base_url']}/{$url}");
        exit;
    }

    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}
