<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CorregirPuntajeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'puntos' => ['required', 'integer', 'not_in:0'],
            'motivo' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Debes registrar el ID del organizador que realiza la correccion.',
            'user_id.exists' => 'El organizador indicado no existe.',
            'puntos.required' => 'Los puntos de ajuste son obligatorios.',
            'puntos.not_in' => 'El ajuste de puntos no puede ser 0.',
            'motivo.required' => 'El motivo de la correccion es obligatorio para la auditoria.',
            'motivo.max' => 'El motivo de la correcion no puede pasar los 255 caracteres.',
        ];
    }
}