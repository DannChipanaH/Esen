<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Solo secretarios pueden subir documentos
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
            'archivo' => [
                'required',
                'file',
                'mimes:pdf,doc,docx',
                'max:20480', // 20MB en kilobytes
            ],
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
            'archivo.required' => 'Debe seleccionar un archivo.',
            'archivo.file' => 'El archivo seleccionado no es válido.',
            'archivo.mimes' => 'El archivo debe ser PDF, DOC o DOCX.',
            'archivo.max' => 'El archivo no puede superar los 20MB.',
        ];
    }
}
