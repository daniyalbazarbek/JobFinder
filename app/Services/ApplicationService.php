<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\ApplicationStatusChanged;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;

class ApplicationService extends BaseService
{
    public function __construct(ApplicationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getApplicationDetails(Application $application): Application
    {
        return $application;
    }

    public function submitApplication(User $user, Vacancy $vacancy, ?string $coverLetter): ?Application
    {
        if (! $vacancy->is_active) {
            return null;
        }

        $resume = $user->resumes()->first();

        if ($resume === null) {
            return null;
        }

        if ($this->repository->applicationExistsForUserAndVacancy($user, $vacancy)) {
            return null;
        }

        try {
            return $this->repository->create([
                'vacancy_id' => $vacancy->id,
                'user_id' => $user->id,
                'resume_id' => $resume->id,
                'cover_letter' => $coverLetter,
                'status' => ApplicationStatus::Pending,
            ]);
        } catch (UniqueConstraintViolationException) {
            // A concurrent request already created the same application.
            return null;
        }
    }

    public function getApplicationsForApplicant(User $user): Collection
    {
        return $this->repository->getApplicationsForApplicant($user);
    }

    public function hasUserAppliedToVacancy(User $user, Vacancy $vacancy): bool
    {
        return $this->repository->applicationExistsForUserAndVacancy($user, $vacancy);
    }

    public function findApplicationForUserAndVacancy(User $user, Vacancy $vacancy): ?Application
    {
        return $this->repository->findForUserAndVacancy($user, $vacancy);
    }

    public function getApplicationsForEmployer(User $user): Collection
    {
        return $user->company
            ? $this->repository->getApplicationsForCompany($user->company)
            : new Collection;
    }

    public function updateApplicationStatus(Application $application, ApplicationStatus $status): Application
    {
        if ($application->status === $status) {
            return $application;
        }

        $updated = $this->repository->update($application, ['status' => $status]);

        $updated->loadMissing('vacancy.company');
        $updated->user->notify(new ApplicationStatusChanged($updated));

        return $updated;
    }
}
