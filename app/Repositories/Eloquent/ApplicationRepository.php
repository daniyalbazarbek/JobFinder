<?php

namespace App\Repositories\Eloquent;

use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ApplicationRepository extends BaseRepository implements ApplicationRepositoryInterface
{
    public function __construct(Application $application)
    {
        parent::__construct($application);
    }

    public function getApplicationsForApplicant(User $user): Collection
    {
        return $this->model
            ->newQuery()
            ->with(['vacancy.company', 'resume'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }

    public function getApplicationsForCompany(Company $company): Collection
    {
        return $this->model
            ->newQuery()
            ->with(['user', 'resume.experiences', 'resume.educations', 'vacancy.company'])
            ->whereHas('vacancy', fn ($query) => $query->where('company_id', $company->id))
            ->latest()
            ->get();
    }

    public function applicationExistsForUserAndVacancy(User $user, Vacancy $vacancy): bool
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->where('vacancy_id', $vacancy->id)
            ->exists();
    }

    public function findForUserAndVacancy(User $user, Vacancy $vacancy): ?Application
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->where('vacancy_id', $vacancy->id)
            ->first();
    }
}
