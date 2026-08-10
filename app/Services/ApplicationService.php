<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ApplicationService extends BaseService
{
    public function __construct(ApplicationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function apply(User $user, Vacancy $vacancy, ?string $coverLetter): ?Application
    {
        $resume = $user->resumes()->first();

        if ($resume === null) {
            return null;
        }

        if ($this->repository->hasForVacancy($user, $vacancy)) {
            return null;
        }

        return $this->repository->create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $user->id,
            'resume_id' => $resume->id,
            'cover_letter' => $coverLetter,
            'status' => ApplicationStatus::Pending,
        ]);
    }

    public function forApplicant(User $user): Collection
    {
        return $this->repository->forApplicant($user);
    }

    public function hasApplied(User $user, Vacancy $vacancy): bool
    {
        return $this->repository->hasForVacancy($user, $vacancy);
    }

    public function forEmployer(User $user): Collection
    {
        return $user->company
            ? $this->repository->forEmployer($user->company)
            : new Collection;
    }

    public function updateStatus(Application $application, ApplicationStatus $status): Application
    {
        return $this->repository->update($application, ['status' => $status]);
    }
}
