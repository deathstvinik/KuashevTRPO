<?php
namespace App\Core;
class Router {
    private array $routes = [];
    public function get(string $path, callable $handler): void { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, callable $handler): void { $this->routes['POST'][$path] = $handler; }
    public function dispatch(string $method, string $path): void {
        if (!isset($this->routes[$method][$path])) {
            http_response_code(404);
            echo View::render('error', ['message' => 'Страница не найдена']);
            return;
        }
        call_user_func($this->routes[$method][$path]);
    }
}
