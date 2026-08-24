<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class VacancyService extends BaseService
{
    public function __construct(VacancyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function catalog(?string $search = null, ?string $location = null): LengthAwarePaginator
    {
        return $this->repository->paginateActive($search, $location);
    }

    public function showPublic(Vacancy $vacancy): Vacancy
    {
        abort_unless($vacancy->is_active, 404);

        return $vacancy->load('company');
    }

    public function createForCompany(Company $company, array $data): Vacancy
    {
        $data['company_id'] = $company->getKey();
        $data['currency'] = 'KZT';
        $data['is_active'] = true;

        return $this->repository->create($data);
    }

    public function forCompany(Company $company): Collection
    {
        return $this->repository->forCompany($company);
    }
}
