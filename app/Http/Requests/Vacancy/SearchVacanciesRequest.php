<?php

namespace App\Http\Requests\Vacancy;

use App\Enums\EmploymentType;
use App\Enums\OpportunityType;
use App\Enums\VacancySource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SearchVacanciesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', Rule::enum(EmploymentType::class)],
            'opportunity_type' => ['nullable', Rule::enum(OpportunityType::class)],
            'source' => ['nullable', Rule::enum(VacancySource::class)],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'min:0', Rule::when($this->filled('salary_min'), ['gte:salary_min'])],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'q' => $this->trimmedInput('q'),
            'location' => $this->trimmedInput('location'),
        ]);
    }

    private function trimmedInput(string $key): mixed
    {
        $value = $this->input($key);

        return is_string($value) ? trim($value) : $value;
    }
}
