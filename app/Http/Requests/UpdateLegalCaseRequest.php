<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLegalCaseRequest extends FormRequest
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
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'case_type' => 'sometimes|in:civil,penal,laboral,familiar,comercial,administrativo,constitucional',
            'status' => 'sometimes|in:open,in_progress,pending,closed,archived',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'client_id' => 'sometimes|exists:clients,id',
            'lawyer_id' => 'sometimes|exists:users,id',
            'court' => 'nullable|string|max:255',
            'judge' => 'nullable|string|max:255',
            'filing_date' => 'nullable|date',
            'closing_date' => 'nullable|date|after_or_equal:filing_date',
            'notes' => 'nullable|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.max' => 'El título no puede exceder los 255 caracteres.',
            'case_type.in' => 'El tipo de caso seleccionado no es válido.',
            'status.in' => 'El estado seleccionado no es válido.',
            'priority.in' => 'La prioridad seleccionada no es válida.',
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'lawyer_id.exists' => 'El abogado seleccionado no existe.',
            'closing_date.after_or_equal' => 'La fecha de cierre debe ser posterior a la fecha de presentación.',
        ];
    }
}
