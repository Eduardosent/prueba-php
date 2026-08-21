<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmpleadoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'nombre_completo' => $this->nombre,
            'correo'          => $this->email,
            'puesto'          => $this->cargo,
            'salario_mensual' => $this->salario,
            'creado_en'       => $this->created_at?->toIso8601String(),
        ];
    }
}