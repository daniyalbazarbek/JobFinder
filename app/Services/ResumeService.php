<?php

namespace App\Services;

use App\Models\Resume;
use App\Models\User;
use App\Repositories\Interfaces\ResumeRepositoryInterface;

class ResumeService extends BaseService
{
    public function __construct(ResumeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getResumeDetails(Resume $resume): Resume
    {
        return $resume;
    }

    public function findResumeForUser(User $user): ?Resume
    {
        return $this->repository->findResumeForUser($user);
    }

    public function userHasResume(User $user): bool
    {
        return $this->repository->resumeExistsForUser($user);
    }

    public function createResumeForUser(User $user, array $data): Resume
    {
        $data['user_id'] = $user->id;
        $data['skills'] = $this->normalizeSkills($data['skills'] ?? null);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data['currency'] = $data['currency'] ?? 'KZT';
        $data['is_active'] = true;

        return $this->repository->create($data);
    }

    public function updateResume(Resume $resume, array $data): Resume
    {
        $data['skills'] = $this->normalizeSkills($data['skills'] ?? null);
        $data['experience_years'] = $data['experience_years'] ?? 0;
        $data['currency'] = $data['currency'] ?? 'KZT';

        return $this->repository->update($resume, $data);
    }

    public function calculateResumeCompletion(Resume $resume): int
    {
        $checks = [
            $resume->summary,
            $resume->phone,
            $resume->city,
            $resume->experience_years > 0,
            $resume->education,
            ! empty($resume->skills),
            $resume->expected_salary,
        ];

        $filled = collect($checks)->filter()->count();

        return (int) round($filled / count($checks) * 100);
    }

    private function normalizeSkills(?string $skills): array
    {
        if ($skills === null || trim($skills) === '') {
            return [];
        }

        return array_values(array_unique(array_filter(array_map(
            fn (string $skill) => trim($skill),
            explode(',', $skills),
        ))));
    }
}
