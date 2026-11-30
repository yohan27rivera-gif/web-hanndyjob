<?php

namespace App\Http\Requests;

use App\Models\PerfilTrabajador;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación del perfil de trabajador (crear y editar).
 * Los tamaños máximos son los de las columnas de perfil_trabajador.
 */
class PerfilTrabajadorRequest extends FormRequest
{
    /** La ruta ya exige el rol "trabajador" (middleware role:trabajador). */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $perfilId = $this->user()->perfilTrabajador()->value('id_perfil_trabajador');

        return [
            'nombre' => ['required', 'string', 'max:50'],
            'apellido' => ['required', 'string', 'max:50'],
            'tipo_documento' => ['required', Rule::in(array_keys(PerfilTrabajador::TIPOS_DOCUMENTO))],
            'numero_documento' => ['required', 'regex:/^[0-9A-Za-z]+$/', 'max:15', Rule::unique('perfil_trabajador', 'numero_documento')->ignore($perfilId, 'id_perfil_trabajador')],
            'correo' => ['required', 'email', 'max:100'],
            'telefono' => ['required', 'regex:/^[0-9+ ]{7,15}$/'],
            'profesion' => ['required', 'string', 'max:50'],
            'disponibilidad' => ['required', Rule::in(array_keys(PerfilTrabajador::DISPONIBILIDAD))],
            'direccion' => ['nullable', 'string', 'max:100'],
            'experiencia' => ['nullable', 'string', 'max:500'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_foto' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Máximo :max caracteres.',
            'email' => 'Escribe un correo válido.',
            'in' => 'Elige una opción de la lista.',
            'numero_documento.regex' => 'Solo letras y números, sin puntos ni espacios.',
            'numero_documento.unique' => 'Ya existe un perfil con este documento.',
            'telefono.regex' => 'Escribe entre 7 y 15 dígitos.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'La foto debe ser JPG, PNG o WEBP.',
            'foto.max' => 'La foto no puede pesar más de 2 MB.',
        ];
    }
}
