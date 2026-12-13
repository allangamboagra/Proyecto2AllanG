<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EquipmentRequest extends FormRequest
{
    /**
     * El rol se revisa en las rutas con el middleware rol:admin.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $id = $this->route('equipment')?->id;

        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('equipment', 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'status' => ['required', Rule::in(['disponible', 'mantenimiento', 'baja'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'El código es obligatorio.',
            'code.unique' => 'Ya existe un equipo con ese código.',
            'name.required' => 'El nombre es obligatorio.',
            'category_id.required' => 'Selecciona una categoría.',
            'status.required' => 'Selecciona un estado.',
        ];
    }
}
