<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface VacancyRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateActiveVacancies(?string $search = null, ?string $location = null, int $perPage = 12): LengthAwarePaginator;

    public function getActiveVacancies(): Collection;

    public function getLatestVacancies(int $limit): Collection;

    public function getVacanciesForCompany(Company $company): Collection;
}
