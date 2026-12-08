<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearJuegoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', 'unique:juegos,nombre'],
            'disponible' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del juego es obligatorio.',
            'nombre.unique' => 'Ese juego ya está registrado en el catalogo.',
            'disponible.boolean' => 'El campo disponible debe ser verdadero o falso.',
        ];
    }
}