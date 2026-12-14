<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierRequest extends FormRequest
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
        $id = $this->route('supplier')?->id;

        return [
            'name' => ['required', 'string', 'max:150', Rule::unique('suppliers', 'name')->ignore($id)],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.unique' => 'Ya existe un proveedor con ese nombre.',
            'name.max' => 'El nombre no puede pasar de 150 caracteres.',
            'email.email' => 'Escriba un correo válido.',
            'email.max' => 'El correo no puede pasar de 150 caracteres.',
            'phone.max' => 'El teléfono no puede pasar de 30 caracteres.',
            'address.max' => 'La dirección no puede pasar de 255 caracteres.',
            'description.max' => 'La descripción no puede pasar de 2000 caracteres.',
        ];
    }
}
