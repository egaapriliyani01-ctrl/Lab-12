<?php
declare(strict_types=1);

namespace Lab12\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    private function addRoute(string $method, string $path, callable|array $handler): void
    {
        $normalized = '/' . trim($path, '/');
        $this->routes[$method][$normalized] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $normalized = '/' . trim($path, '/');
        $handler = $this->routes[$method][$normalized] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '404 - Halaman tidak ditemukan';
            return;
        }

        if (is_array($handler)) {
            [$controller, $action] = $handler;
            $controller->$action();
            return;
        }

        $handler();
    }
}
