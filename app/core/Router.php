<?php
/**
 * Kelas Router (Manajemen Navigasi & Dispatcher)
 * Klinik Gigi Dinda Dental Smile Jambi
 */

class Router {
    private array $routes = [];

    public function add(string $method, string $path, string $controller, string $action, array $middlewares = []): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => trim($path, '/'),
            'controller' => $controller,
            'action' => $action,
            'middlewares' => $middlewares
        ];
    }

    public function dispatch(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        
        // Ambil path dari query parameter 'url' atau REQUEST_URI
        $requestUri = $_GET['url'] ?? '';
        $requestUri = trim($requestUri, '/');

        // Cari rute yang cocok
        $matchedRoute = null;

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $route['path'] === $requestUri) {
                $matchedRoute = $route;
                break;
            }
        }

        if (!$matchedRoute) {
            // Coba rute kosong jika URI kosong
            if ($requestUri === '' && $requestMethod === 'GET') {
                foreach ($this->routes as $route) {
                    if ($route['method'] === 'GET' && $route['path'] === '') {
                        $matchedRoute = $route;
                        break;
                    }
                }
            }
        }

        if (!$matchedRoute) {
            http_response_code(404);
            require_once __DIR__ . '/../views/errors/404.php';
            return;
        }

        // Jalankan middleware jika ada
        foreach ($matchedRoute['middlewares'] as $middleware) {
            $requiredRole = null;
            if (str_starts_with($middleware, 'role:')) {
                $requiredRole = substr($middleware, 5);
                $middleware = 'role';
            }
            $middlewareFile = __DIR__ . "/../middleware/{$middleware}.php";
            if (file_exists($middlewareFile)) {
                require_once $middlewareFile;
            }
        }

        // Jalankan Controller & Action
        $controllerName = $matchedRoute['controller'];
        $actionName = $matchedRoute['action'];

        $controllerFile = __DIR__ . "/../controllers/{$controllerName}.php";
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            if (class_exists($controllerName)) {
                $controllerInstance = new $controllerName();
                if (method_exists($controllerInstance, $actionName)) {
                    $controllerInstance->$actionName();
                    return;
                }
            }
        }

        http_response_code(500);
        echo "Controller [{$controllerName}] atau action [{$actionName}] tidak ditemukan.";
    }
}
