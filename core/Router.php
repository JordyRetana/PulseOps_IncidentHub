<?php

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo '404 - Ruta no encontrada';
            return;
        }

        [$controller, $action] = $handler;
        $instance = new $controller();

        if ($action === 'show') {
            $instance->$action(trim($path, '/'));
            return;
        }

        $instance->$action();
    }
}
