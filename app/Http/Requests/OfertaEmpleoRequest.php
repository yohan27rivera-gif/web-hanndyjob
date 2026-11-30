<?php

namespace App\Http\Requests;

use App\Models\OfertaEmpleo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de una oferta de empleo (crear y editar).
 * Los tamaños máximos son los de las columnas de oferta_empleo.
 */
class OfertaEmpleoRequest extends FormRequest
{
    /** El permiso (rol empleador y dueño de la oferta) lo revisan la ruta y la policy. */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:1000'],
            'ubicacion' => ['required', 'string', 'max:100'],
            'salario' => ['nullable', 'string', 'max:50'],
            'tipo_contrato' => ['required', Rule::in(array_keys(OfertaEmpleo::TIPOS_CONTRATO))],
            'jornada' => ['required', Rule::in(array_keys(OfertaEmpleo::JORNADAS))],
            // El estado solo se envía al editar
            'estado' => ['sometimes', Rule::in(array_keys(OfertaEmpleo::ESTADOS))],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'max' => 'Máximo :max caracteres.',
            'in' => 'Elige una opción de la lista.',
        ];
    }
}
