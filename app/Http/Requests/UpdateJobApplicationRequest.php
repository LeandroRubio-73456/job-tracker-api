<?php

namespace App\Http\Requests;

use App\Models\JobApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobApplicationRequest extends FormRequest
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
        $rules = [];

        if ($this->has('company')) {
            $rules['company'] = ['required', 'string', 'max:255'];
        }

        if ($this->has('position')) {
            $rules['position'] = ['required', 'string', 'max:255'];
        }

        if ($this->has('source_url')) {
            $rules['source_url'] = ['nullable', 'url:http,https', 'max:2048'];
        }

        if ($this->has('status')) {
            $rules['status'] = ['required', Rule::in(JobApplication::STATUSES)];
        }

        if ($this->has('applied_at')) {
            $rules['applied_at'] = ['nullable', 'date'];
        }

        if ($this->has('deadline_at')) {
            $rules['deadline_at'] = ['nullable', 'date'];
        }

        if ($this->has('interview_at')) {
            $rules['interview_at'] = ['nullable', 'date'];
        }

        if ($this->has('interview_time')) {
            $rules['interview_time'] = ['nullable', 'date_format:H:i'];
        }

        if ($this->has('responded_at')) {
            $rules['responded_at'] = ['nullable', 'date'];
        }

        if ($this->has('notes')) {
            $rules['notes'] = ['nullable', 'string', 'max:10000'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreJobApplicationRequest)->messages();
    }
}
