<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLegalCaseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'case_type' => 'required|in:civil,penal,laboral,familiar,comercial,administrativo,constitucional',
            'status' => 'sometimes|in:open,in_progress,pending,closed,archived',
            'priority' => 'required|in:low,medium,high,urgent',
            'client_id' => 'required|exists:clients,id',
            'lawyer_id' => 'required|exists:users,id',
            'court' => 'nullable|string|max:255',
            'judge' => 'nullable|string|max:255',
            'filing_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'El título del caso es obligatorio.',
            'title.max' => 'El título no puede exceder los 255 caracteres.',
            'case_type.required' => 'El tipo de caso es obligatorio.',
            'case_type.in' => 'El tipo de caso seleccionado no es válido.',
            'priority.required' => 'La prioridad es obligatoria.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
            'client_id.required' => 'El cliente es obligatorio.',
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'lawyer_id.required' => 'El abogado asignado es obligatorio.',
            'lawyer_id.exists' => 'El abogado seleccionado no existe.',
            'filing_date.date' => 'La fecha de presentación debe ser una fecha válida.',
            'court.max' => 'El nombre del juzgado no puede exceder los 255 caracteres.',
            'judge.max' => 'El nombre del juez no puede exceder los 255 caracteres.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title' => 'título',
            'case_type' => 'tipo de caso',
            'priority' => 'prioridad',
            'client_id' => 'cliente',
            'lawyer_id' => 'abogado',
            'court' => 'juzgado',
            'judge' => 'juez',
            'filing_date' => 'fecha de presentación',
        ];
    }
}
