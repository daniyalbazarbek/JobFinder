<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface CompanyRepositoryInterface extends BaseRepositoryInterface
{
    public function getCompaniesWithVacancyCounts(): Collection;

    public function findCompanyForUser(User $user): ?Company;
}
