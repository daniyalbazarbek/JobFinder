<?php

namespace App\Http\Requests\Vacancy;

use App\Enums\EmploymentType;
use App\Enums\OpportunityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isInternship = fn (): bool => $this->input('opportunity_type') === OpportunityType::Internship->value;

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'salary_from' => ['nullable', 'numeric', 'min:0'],
            'salary_to' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:3'],
            'employment_type' => ['required', Rule::enum(EmploymentType::class)],
            'location' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
            'opportunity_type' => ['nullable', Rule::enum(OpportunityType::class)],
            'duration_months' => ['nullable', 'integer', 'min:1', 'max:60', Rule::requiredIf($isInternship)],
            'application_deadline' => ['nullable', 'date', Rule::requiredIf($isInternship)],
            'stipend' => ['nullable', 'integer', 'min:0'],
            'required_study_year' => ['nullable', 'integer', 'min:1', 'max:6'],
            'required_study_program' => ['nullable', 'string', 'max:255'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'is_remote' => ['sometimes', 'boolean'],
            'language' => ['nullable', 'string', 'max:64'],
        ];
    }
}
