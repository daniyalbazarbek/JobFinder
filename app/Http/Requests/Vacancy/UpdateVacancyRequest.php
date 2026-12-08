<?php

namespace App\Http\Requests\Vacancy;

use App\Enums\EmploymentType;
use App\Enums\OpportunityType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isInternship = fn (): bool => $this->input('opportunity_type') === OpportunityType::Internship->value;

        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'salary_from' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'salary_to' => ['sometimes', 'nullable', 'numeric', 'min:0'],
            'currency' => ['sometimes', 'nullable', 'string', 'max:3'],
            'employment_type' => ['sometimes', Rule::enum(EmploymentType::class)],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
            'opportunity_type' => ['sometimes', Rule::enum(OpportunityType::class)],
            'duration_months' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:60', Rule::requiredIf($isInternship)],
            'application_deadline' => ['sometimes', 'nullable', 'date', Rule::requiredIf($isInternship)],
            'stipend' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'required_study_year' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:6'],
            'required_study_program' => ['sometimes', 'nullable', 'string', 'max:255'],
            'seats' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:1000'],
            'is_remote' => ['sometimes', 'boolean'],
            'language' => ['sometimes', 'nullable', 'string', 'max:64'],
        ];
    }
}
