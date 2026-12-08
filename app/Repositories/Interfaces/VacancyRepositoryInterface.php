<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use App\Models\Vacancy;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface VacancyRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateActiveVacancies(array $filters = [], int $perPage = 12): LengthAwarePaginator;

    public function getActiveVacancies(array $filters = []): Collection;

    public function getLatestVacancies(int $limit): Collection;

    public function getLatestInternships(int $limit): Collection;

    public function getVacanciesForCompany(Company $company): Collection;

    public function getActiveVacanciesForCompany(Company $company): Collection;

    public function hasApplications(Vacancy $vacancy): bool;
}
