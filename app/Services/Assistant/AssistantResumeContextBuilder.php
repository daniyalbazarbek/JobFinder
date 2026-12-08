<?php

namespace App\Services\Assistant;

use App\Models\User;
use App\Services\ResumeService;

class AssistantResumeContextBuilder
{
    public function __construct(protected ResumeService $resumes) {}

    /**
     * Build a safe, AI-friendly snapshot of the user's resume. Contact
     * details and identifiers are deliberately excluded.
     *
     * @return array<string, mixed>
     */
    public function build(?User $user): array
    {
        if ($user === null) {
            return [
                'authenticated' => false,
                'has_resume' => false,
                'has_skills' => false,
            ];
        }

        $resume = $this->resumes->findResumeForUser($user);

        if ($resume === null) {
            return [
                'authenticated' => true,
                'has_resume' => false,
                'has_skills' => false,
            ];
        }

        return [
            'authenticated' => true,
            'has_resume' => true,
            'has_skills' => ! empty($resume->skills),
            'title' => $resume->title,
            'city' => $resume->city,
            'skills' => array_values($resume->skills ?? []),
            'experience_years' => $resume->experience_years,
            'expected_salary' => $resume->expected_salary,
            'edit_url' => route('resumes.edit', $resume),
        ];
    }
}
