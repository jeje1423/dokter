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

    protected function requirePostWithCsrf(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Helper::verifyCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            require_once __DIR__ . '/../views/errors/403.php';
            exit;
        }
    }
}
