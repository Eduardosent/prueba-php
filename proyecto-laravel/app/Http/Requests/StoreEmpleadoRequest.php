<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmpleadoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'  => 'required|string|max:100',
            'email'   => 'required|email|unique:empleados,email|max:100',
            'cargo'   => 'required|string|max:50',
            'salario' => 'required|numeric|min:0.01',
        ];
    }
}