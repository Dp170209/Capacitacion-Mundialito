<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnotarPuntajeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'participante_id' => ['required', 'integer', 'exists:participantes,id'],
            'puntos' => ['required', 'integer', 'min:1'],
            'motivo' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'participante_id.required' => 'Debes indicar que participante anota el punto.',
            'participante_id.exists' => 'El participante no existe.',
            'puntos.required' => 'La cantidad de puntos es obligatoria.',
            'puntos.integer' => 'Los puntos deben ser un numero entero.',
            'puntos.min' => 'Debes anotar al menos 1 punto.',
        ];
    }
}