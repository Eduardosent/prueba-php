<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Resources\EmpleadoResource;
use App\Models\Empleado;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EmpleadoApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return EmpleadoResource::collection(Empleado::orderBy('id', 'desc')->get());
    }

    public function store(StoreEmpleadoRequest $request): JsonResponse
    {
        $empleado = Empleado::create($request->validated());

        return (new EmpleadoResource($empleado))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Empleado $empleado): EmpleadoResource
    {
        return new EmpleadoResource($empleado);
    }
}