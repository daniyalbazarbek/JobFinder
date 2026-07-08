<?php

namespace App\Http\Requests\Application;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\ApplicationStatus;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'vacancy_id' => ['required', 'exists:vacancies,id'],
            'user_id' => ['required', 'exists:users,id'],
            'resume_id' => ['required', 'exists:resumes,id'],
            'cover_letter' => ['nullable', 'string'],
            'status' => ['sometimes', Rule::enum(ApplicationStatus::class)],
        ];
    }
}
