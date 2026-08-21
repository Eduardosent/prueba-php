<?php

declare(strict_types=1);

namespace Src\Core;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, array $handler): void
    {
        $this->routes[] = [
            'method'  => strtoupper($method),
            'path'    => $path,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([0-9]+)', $route['path']);
            $pattern = "#^" . $pattern . "$#";

            if ($route['method'] === strtoupper($method) && preg_match($pattern, $path, $matches)) {
                array_shift($matches);
                [$controllerClass, $action] = $route['handler'];
                (new $controllerClass())->$action(...$matches);
                return;
            }
        }

        http_response_code(404);
        echo json_encode(['error' => 'Ruta no encontrada']);
    }
}