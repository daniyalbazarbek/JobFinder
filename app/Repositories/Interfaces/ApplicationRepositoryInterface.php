<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Database\Eloquent\Collection;

interface ApplicationRepositoryInterface extends BaseRepositoryInterface
{
    public function forApplicant(User $user): Collection;

    public function forEmployer(Company $company): Collection;

    public function hasForVacancy(User $user, Vacancy $vacancy): bool;
}
