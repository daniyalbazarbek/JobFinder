<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class VacancyService extends BaseService
{
    public function __construct(VacancyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getFilteredActiveVacancies(array $filters = []): Collection
    {
        return $this->repository->getActiveVacancies($filters);
    }

    public function getLatestVacancies(int $limit = 2): Collection
    {
        return $this->repository->getLatestVacancies($limit);
    }

    public function paginatePublicVacancies(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->repository->paginateActiveVacancies($filters, $perPage);
    }

    public function getPublicVacancy(Vacancy $vacancy): Vacancy
    {
        return $vacancy->load('company');
    }

    public function createVacancyForCompany(Company $company, array $data): Vacancy
    {
        $data['company_id'] = $company->id;
        $data['currency'] = 'KZT';
        $data['is_active'] = true;

        return $this->repository->create($data);
    }

    public function updateVacancy(Vacancy $vacancy, array $data): Vacancy
    {
        return $this->repository->update($vacancy, Arr::only($data, [
            'title',
            'description',
            'salary_from',
            'salary_to',
            'employment_type',
            'location',
            'is_active',
        ]));
    }

    public function deleteVacancy(Vacancy $vacancy): bool
    {
        if ($this->repository->hasApplications($vacancy)) {
            return false;
        }

        return $this->repository->delete($vacancy);
    }

    public function setVacancyAvailability(Vacancy $vacancy, bool $active): Vacancy
    {
        return $this->repository->update($vacancy, ['is_active' => $active]);
    }

    public function getVacanciesForCompany(Company $company): Collection
    {
        return $this->repository->getVacanciesForCompany($company);
    }

    public function getActiveVacanciesForCompany(Company $company): Collection
    {
        return $this->repository->getActiveVacanciesForCompany($company);
    }
}
