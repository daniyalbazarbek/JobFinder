<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\ApplicationStatus;

class UpdateApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vacancy_id' => ['sometimes', 'exists:vacancies,id'],
            'user_id' => ['sometimes', 'exists:users,id'],
            'resume_id' => ['sometimes', 'exists:resumes,id'],
            'cover_letter' => ['sometimes', 'nullable', 'string'],
            'status' => ['sometimes', Rule::enum(ApplicationStatus::class)],
        ];
    }
}
