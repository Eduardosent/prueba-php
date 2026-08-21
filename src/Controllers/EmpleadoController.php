<?php

declare(strict_types=1);

namespace Src\Controllers;

use Src\Models\Empleado;

class EmpleadoController
{
    // Renderiza la página web HTML
    public function renderWeb(): void
    {
        $empleados = Empleado::todos();
        require __DIR__ . '/../Views/empleados.php';
    }

    // Endpoint API para datos puros
    public function index(): void
    {
        $this->jsonResponse(['status' => 'success', 'data' => Empleado::todos()], 200);
    }

    private function jsonResponse(array $data, int $code): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}