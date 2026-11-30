<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación del perfil de empleador (crear y editar).
 * Los tamaños máximos son los de las columnas de perfil_empleador.
 */
class PerfilEmpleadorRequest extends FormRequest
{
    /** La ruta ya exige el rol "empleador" (middleware role:empleador). */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $perfilId = $this->user()->perfilEmpleador()->value('id_perfil_empleador');

        return [
            'razon_social' => ['required', 'string', 'max:100'],
            'nit' => ['required', 'regex:/^[0-9-]+$/', 'max:15', Rule::unique('perfil_empleador', 'nit')->ignore($perfilId, 'id_perfil_empleador')],
            'correo' => ['required', 'email', 'max:100'],
            'telefono' => ['required', 'regex:/^[0-9+ ]{7,15}$/'],
            'direccion' => ['nullable', 'string', 'max:100'],
            'ciudad' => ['nullable', 'string', 'max:50'],
            'descripcion_empresa' => ['nullable', 'string', 'max:400'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_logo' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Máximo :max caracteres.',
            'email' => 'Escribe un correo válido.',
            'nit.regex' => 'Solo números y guion. Ej: 900123456-7',
            'nit.unique' => 'Ya existe una empresa con este NIT.',
            'telefono.regex' => 'Escribe entre 7 y 15 dígitos.',
            'logo.image' => 'El archivo debe ser una imagen.',
            'logo.mimes' => 'El logo debe ser JPG, PNG o WEBP.',
            'logo.max' => 'El logo no puede pesar más de 2 MB.',
        ];
    }
}
