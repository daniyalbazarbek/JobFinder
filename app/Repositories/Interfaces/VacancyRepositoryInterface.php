<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface VacancyRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateActive(int $perPage = 12): LengthAwarePaginator;

    public function forCompany(Company $company): Collection;
}
