<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VotarJuegoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'participante_id' => ['required', 'integer', 'exists:participantes,id'],
            'juego_id' => ['required', 'integer', 'exists:juegos,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'participante_id.required' => 'El ID del participante es obligatorio.',
            'participante_id.exists' => 'El participante no existe.',
            'juego_id.required' => 'Debes seleccionar un juego para votar.',
            'juego_id.exists' => 'El juego seleccionado no existe.',
        ];
    }
}