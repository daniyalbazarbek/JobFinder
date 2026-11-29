<?php

namespace App\Http\Requests\Resume;

use Illuminate\Foundation\Http\FormRequest;

class StoreResumeRequest extends FormRequest
{
    use ValidatesResumeSections;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->sectionRules(), [
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'experience_years' => ['nullable', 'integer', 'min:0'],
            'education' => ['nullable', 'string'],
            'expected_salary' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:3'],
            'is_active' => ['boolean'],
            // Must be sent as multipart/form-data: files are not accepted in JSON payloads.
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);
    }
}
