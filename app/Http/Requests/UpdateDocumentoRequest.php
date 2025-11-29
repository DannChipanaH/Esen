<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Solo secretarios pueden editar documentos
        // La verificación de que sea el creador se hace en la policy
        return auth()->user()->isSecretario();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => [
                'required',
                'string',
                'max:255',
            ],
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'categoria' => [
                'required',
                'in:curriculo,resolucion,otro',
            ],
            'fecha_documento' => [
                'required',
                'date',
            ],
            // NO se permite actualizar el archivo, solo metadatos
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',
            'descripcion.max' => 'La descripción no puede superar los 1000 caracteres.',
            'categoria.required' => 'Debe seleccionar una categoría.',
            'categoria.in' => 'La categoría seleccionada no es válida.',
            'fecha_documento.required' => 'La fecha del documento es obligatoria.',
            'fecha_documento.date' => 'La fecha del documento no es válida.',
        ];
    }
}
