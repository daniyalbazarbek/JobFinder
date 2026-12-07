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
            'university' => ['nullable', 'string', 'max:255'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'study_program' => ['nullable', 'string', 'max:255'],
            'study_year' => ['nullable', 'integer', 'min:1', 'max:6'],
            'graduation_year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'gpa' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'academic_interests' => ['sometimes', 'nullable'],
            'languages' => ['sometimes', 'nullable'],
            'availability' => ['nullable', 'string', 'max:255'],
            'open_to_offers' => ['sometimes', 'boolean'],
        ]);
    }
}
