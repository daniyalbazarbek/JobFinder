<?php

namespace App\Http\Requests\Resume;

use Illuminate\Foundation\Http\FormRequest;

class UpdateResumeRequest extends FormRequest
{
    use ValidatesResumeSections;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->sectionRules(), [
            // Ownership is server-controlled: user_id is never accepted from the client.
            'title' => ['sometimes', 'string', 'max:255'],
            'summary' => ['sometimes', 'nullable', 'string'],
            'experience_years' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'education' => ['sometimes', 'nullable', 'string'],
            'expected_salary' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'max:3'],
            'is_active' => ['sometimes', 'boolean'],
            // Must be sent as multipart/form-data: files are not accepted in JSON payloads.
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'remove_file' => ['nullable', 'boolean'],
            'university' => ['sometimes', 'nullable', 'string', 'max:255'],
            'faculty' => ['sometimes', 'nullable', 'string', 'max:255'],
            'study_program' => ['sometimes', 'nullable', 'string', 'max:255'],
            'study_year' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:6'],
            'graduation_year' => ['sometimes', 'nullable', 'integer', 'min:2000', 'max:2100'],
            'gpa' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:5'],
            'academic_interests' => ['sometimes', 'nullable'],
            'languages' => ['sometimes', 'nullable'],
            'availability' => ['sometimes', 'nullable', 'string', 'max:255'],
            'open_to_offers' => ['sometimes', 'boolean'],
        ]);
    }
}
