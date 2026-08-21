<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\View\View;

class EmpleadoWebController extends Controller
{
    public function __invoke(): View
    {
        $empleados = Empleado::orderBy('id', 'desc')->get();
        return view('empleados', compact('empleados'));
    }
}