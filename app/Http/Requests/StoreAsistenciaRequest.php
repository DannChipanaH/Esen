<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAsistenciaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Solo secretarios pueden marcar asistencias
        return $this->user()->isSecretario();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'asistencias' => ['required', 'array'],
            'asistencias.*.user_id' => ['required', 'exists:users,id'],
            'asistencias.*.estado' => ['required', Rule::in(['presente', 'falta', 'licencia'])],
            'asistencias.*.observaciones' => ['nullable', 'string', 'max:500'],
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
            'asistencias.required' => 'Debe registrar al menos una asistencia.',
            'asistencias.array' => 'Las asistencias deben ser un array.',
            'asistencias.*.user_id.required' => 'El ID del usuario es obligatorio.',
            'asistencias.*.user_id.exists' => 'El usuario seleccionado no existe.',
            'asistencias.*.estado.required' => 'El estado de asistencia es obligatorio.',
            'asistencias.*.estado.in' => 'El estado debe ser: presente, falta o licencia.',
            'asistencias.*.observaciones.max' => 'Las observaciones no pueden exceder 500 caracteres.',
        ];
    }
}
