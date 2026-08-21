<?php

declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    // Convierte el namespace (ej. Src\Core\Router) a ruta de archivo
    $path = str_replace('\\', '/', $class);

    // Ajusta la primera carpeta a minúsculas (Src -> src, Config -> config)
    $parts = explode('/', $path);
    $parts[0] = strtolower($parts[0]);
    $normalizedPath = implode('/', $parts);

    $file = __DIR__ . '/../' . $normalizedPath . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use Src\Core\Router;
use Src\Controllers\EmpleadoController;

$router = new Router();
$router->add('GET', '/api/empleados', [EmpleadoController::class, 'index']);
$router->add('GET', '/api/empleados/{id}', [EmpleadoController::class, 'show']);
$router->add('POST', '/api/empleados', [EmpleadoController::class, 'store']);
// Registrar la ruta raíz para la vista web
$router->add('GET', '/', [EmpleadoController::class, 'renderWeb']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);