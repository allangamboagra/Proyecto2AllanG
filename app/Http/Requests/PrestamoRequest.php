<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrestamoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'equipos' => ['required', 'array', 'min:1'],
            'equipos.*' => ['integer', 'exists:equipment,id'],
            'inicio' => ['required', 'date_format:Y-m-d'],
            'fin' => ['required', 'date_format:Y-m-d'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'equipos.required' => 'Selecciona al menos un equipo.',
            'equipos.min' => 'Selecciona al menos un equipo.',
            'inicio.required' => 'La fecha de inicio es obligatoria.',
            'inicio.date_format' => 'La fecha de inicio no es válida.',
            'fin.required' => 'La fecha de fin es obligatoria.',
            'fin.date_format' => 'La fecha de fin no es válida.',
        ];
    }
}
