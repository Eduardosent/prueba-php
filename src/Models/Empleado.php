<?php

declare(strict_types=1);

namespace Src\Models;

use Config\Database;

class Empleado
{
    public static function todos(): array
    {
        $stmt = Database::getConnection()->query("SELECT * FROM empleados ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public static function buscar(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare("SELECT * FROM empleados WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function crear(array $data): int
    {
        $sql = "INSERT INTO empleados (nombre, email, cargo, salario) VALUES (:nombre, :email, :cargo, :salario)";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([
            'nombre'  => $data['nombre'],
            'email'   => $data['email'],
            'cargo'   => $data['cargo'],
            'salario' => $data['salario'],
        ]);
        return (int) Database::getConnection()->lastInsertId();
    }
}