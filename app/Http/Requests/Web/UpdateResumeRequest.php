<?php

namespace App\Http\Requests\Web;

use App\Http\Requests\Resume\ValidatesResumeSections;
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
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:255'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'education' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string'],
            'expected_salary' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:3'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'remove_file' => ['nullable', 'boolean'],
        ]);
    }
}
