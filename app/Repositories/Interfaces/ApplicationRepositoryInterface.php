<?php

namespace App\Repositories\Interfaces;

use App\Models\Application;
use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Collection;

interface ApplicationRepositoryInterface extends BaseRepositoryInterface
{
    public function getApplicationsForApplicant(User $user): Collection;

    public function getApplicationsForCompany(Company $company): Collection;

    public function applicationExistsForUserAndVacancy(User $user, Vacancy $vacancy): bool;

    public function findForUserAndVacancy(User $user, Vacancy $vacancy): ?Application;
}
