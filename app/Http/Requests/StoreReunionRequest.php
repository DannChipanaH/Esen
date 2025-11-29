<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReunionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Reunion::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:255'],
            'fecha_hora' => ['required', 'date', 'after_or_equal:today'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'agenda' => ['nullable', 'string'],
            'estado' => ['required', Rule::in(['programada', 'en_curso', 'finalizada', 'cancelada'])],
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
            'titulo.required' => 'El título de la reunión es obligatorio.',
            'titulo.max' => 'El título no puede exceder 255 caracteres.',
            'fecha_hora.required' => 'La fecha y hora son obligatorias.',
            'fecha_hora.date' => 'La fecha y hora deben ser válidas.',
            'fecha_hora.after_or_equal' => 'La fecha y hora deben ser hoy o en el futuro.',
            'lugar.max' => 'El lugar no puede exceder 255 caracteres.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ];
    }
}
