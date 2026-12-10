<?php

namespace App\Http\Requests;

use App\Models\JobApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreJobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'company' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'source_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'status' => ['sometimes', 'required', Rule::in(JobApplication::STATUSES)],
            'applied_at' => ['sometimes', 'nullable', 'date'],
            'deadline_at' => ['sometimes', 'nullable', 'date'],
            'interview_at' => ['sometimes', 'nullable', 'date'],
            'interview_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'responded_at' => ['sometimes', 'nullable', 'date'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'company.required' => 'La empresa es obligatoria.',
            'company.max' => 'La empresa no puede tener más de 255 caracteres.',
            'position.required' => 'El puesto es obligatorio.',
            'position.max' => 'El puesto no puede tener más de 255 caracteres.',
            'source_url.url' => 'El enlace debe comenzar con http:// o https://.',
            'source_url.max' => 'El enlace no puede tener más de 2048 caracteres.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
            'applied_at.date' => 'La fecha de postulación no es válida.',
            'deadline_at.date' => 'La fecha límite no es válida.',
            'interview_at.date' => 'La fecha de entrevista no es válida.',
            'interview_time.date_format' => 'La hora de entrevista debe usar el formato HH:MM.',
            'responded_at.date' => 'La fecha de respuesta no es válida.',
            'notes.max' => 'Las notas no pueden tener más de 10000 caracteres.',
        ];
    }
}
