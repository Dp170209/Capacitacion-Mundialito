<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnirseJornadaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_apodo' => ['required', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_apodo.required' => 'El apodo del participante es obligatorio.',
            'nombre_apodo.max' => 'El apodo no puede superar los 100 caracteres.',
        ];
    }
}