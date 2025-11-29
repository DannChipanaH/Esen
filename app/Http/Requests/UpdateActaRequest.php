<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateActaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $acta = $this->route('acta');
        
        // Solo secretarios pueden editar
        if (!auth()->user()->isSecretario()) {
            return false;
        }
        
        // Solo se puede editar si está en borrador
        return $acta->puedeEditarse();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contenido' => [
                'required',
                'string',
                'min:100',
            ],
            'ruta_archivo' => [
                'nullable',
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
            'contenido.required' => 'El contenido del acta es obligatorio.',
            'contenido.min' => 'El contenido debe tener al menos 100 caracteres.',
            'ruta_archivo.mimes' => 'El archivo debe ser PDF, DOC o DOCX.',
            'ruta_archivo.max' => 'El archivo no puede superar los 20MB.',
        ];
    }
}
