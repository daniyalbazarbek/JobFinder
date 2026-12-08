<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class SearchStudentsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vacancy_id' => ['nullable', 'integer', 'exists:vacancies,id'],
            'university' => ['nullable', 'string', 'max:255'],
            'study_program' => ['nullable', 'string', 'max:255'],
            'study_year' => ['nullable', 'integer', 'min:1', 'max:6'],
            'city' => ['nullable', 'string', 'max:255'],
            'skill' => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'university' => $this->trimmed('university'),
            'study_program' => $this->trimmed('study_program'),
            'city' => $this->trimmed('city'),
            'skill' => $this->trimmed('skill'),
        ]);
    }

    private function trimmed(string $key): mixed
    {
        $value = $this->input($key);

        return is_string($value) ? trim($value) : $value;
    }
}
