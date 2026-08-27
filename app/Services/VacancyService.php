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

    public function paginatePublicVacancies(?string $search = null, ?string $location = null): LengthAwarePaginator
    {
        return $this->repository->paginateActiveVacancies($search, $location);
    }

    public function getPublicVacancy(Vacancy $vacancy): Vacancy
    {
        abort_unless($vacancy->is_active, 404);

        return $vacancy->load('company');
    }

    public function createVacancyForCompany(Company $company, array $data): Vacancy
    {
        $data['company_id'] = $company->id;
        $data['currency'] = 'KZT';
        $data['is_active'] = true;

        return $this->repository->create($data);
    }

    public function getVacanciesForCompany(Company $company): Collection
    {
        return $this->repository->getVacanciesForCompany($company);
    }
}
