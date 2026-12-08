<?php

namespace App\Services;

use App\Enums\OpportunityType;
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

    public function getLatestInternships(int $limit = 3): Collection
    {
        return $this->repository->getLatestInternships($limit);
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
        $data['opportunity_type'] = $data['opportunity_type'] ?? OpportunityType::Job->value;
        $data['is_remote'] = (bool) ($data['is_remote'] ?? false);

        if ($data['opportunity_type'] === OpportunityType::Job->value) {
            $data = array_merge($data, [
                'duration_months' => null,
                'stipend' => null,
                'application_deadline' => null,
                'required_study_year' => null,
                'required_study_program' => null,
                'seats' => null,
                'is_remote' => false,
                'language' => null,
            ]);
        }

        return $this->repository->create($data);
    }

    public function updateVacancy(Vacancy $vacancy, array $data): Vacancy
    {
        $data = Arr::only($data, [
            'title',
            'description',
            'salary_from',
            'salary_to',
            'employment_type',
            'location',
            'is_active',
            'opportunity_type',
            'duration_months',
            'stipend',
            'application_deadline',
            'required_study_year',
            'required_study_program',
            'seats',
            'is_remote',
            'language',
        ]);

        if (array_key_exists('is_remote', $data)) {
            $data['is_remote'] = (bool) $data['is_remote'];
        }

        if (($data['opportunity_type'] ?? null) === OpportunityType::Job->value) {
            $data = array_merge($data, [
                'duration_months' => null,
                'stipend' => null,
                'application_deadline' => null,
                'required_study_year' => null,
                'required_study_program' => null,
                'seats' => null,
                'is_remote' => false,
                'language' => null,
            ]);
        }

        return $this->repository->update($vacancy, $data);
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
