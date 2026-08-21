<?php

use App\Http\Controllers\Api\EmpleadoApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('empleados', EmpleadoApiController::class);