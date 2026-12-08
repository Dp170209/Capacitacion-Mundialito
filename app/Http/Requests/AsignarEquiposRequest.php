<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AsignarEquiposRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'modo' => ['required', 'in:MANUAL,SORTEO'],
            'asignaciones' => ['required_if:modo,MANUAL', 'array', 'min:1'],
            'asignaciones.*.participante_id' => ['required_if:modo,MANUAL', 'integer', 'exists:participantes,id'],
            'asignaciones.*.equipo_id' => ['required_if:modo,MANUAL', 'integer', 'exists:equipos,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'modo.required' => 'Debes elegir el modo manual o sorteo.',
            'modo.in' => 'El modo solo puede ser manual o sorteo.',
            'asignaciones.required_if' => 'Debes enviar las asignaciones cuando el modo es manual.',
            'asignaciones.*.participante_id.exists' => 'Uno de los participantes no existe.',
            'asignaciones.*.equipo_id.exists' => 'Uno de los equipos no existe.',
        ];
    }
}