<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CrearJornadaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'titulo' => ['required', 'string', 'max:150'],
            'metodo_seleccion' => ['required', 'in:VOTACION,SORTEO'],
            'equipos' => ['required', 'array', 'min:2'],
            'equipos.*' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.exists' => 'El organizador indicado no existe.',
            'titulo.required' => 'El titulo de la jornada es obligatorio.',
            'metodo_seleccion.required' => 'Debes indicar si la selección sera por votacion o sorteo.',
            'metodo_seleccion.in' => 'El metodo de seleccion solo puede ser votacion o sorteo.',
            'equipos.required' => 'Debes enviar la lista de equipos.',
            'equipos.min' => 'Se necesitan al menos 2 equipos para iniciar una jornada.',
        ];
    }
}