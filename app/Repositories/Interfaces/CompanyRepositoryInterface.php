<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CompanyRepositoryInterface extends BaseRepositoryInterface
{
    public function getCompaniesWithVacancyCounts(): Collection;

    public function paginateWithVacancyCounts(int $perPage = 20): LengthAwarePaginator;

    public function findCompanyForUser(User $user): ?Company;

    public function firstOrCreateForUser(User $user, array $data): Company;
}
