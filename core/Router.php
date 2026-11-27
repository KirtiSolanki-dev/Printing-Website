<?php
namespace Core;

/**
 * Indu Printers - HTTP Method-Aware URL Router
 */
class Router
{
    private array $routes = [];

    public function add(string $path, string $controller, string $action, string $method = 'ANY'): void
    {
        $key = strtoupper($method) . ':' . trim($path, '/');
        $this->routes[$key] = [
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function dispatch(string $url, string $method = 'GET'): void
    {
        $normalized = trim($url, '/');
        $methodKey = strtoupper($method) . ':' . $normalized;
        $anyKey = 'ANY:' . $normalized;

        $route = $this->routes[$methodKey] ?? $this->routes[$anyKey] ?? null;

        if ($route === null) {
            http_response_code(404);
            echo '404 - Page Not Found';
            return;
        }

        $controllerName = $route['controller'];
        $action = $route['action'];

        $controller = new $controllerName();
        $controller->$action();
    }
}
