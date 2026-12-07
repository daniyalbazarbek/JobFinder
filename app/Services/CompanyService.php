<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class CompanyService extends BaseService
{
    public function __construct(CompanyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function getCompanyDetails(Company $company): Company
    {
        return $company;
    }

    public function calculateProfileCompletion(Company $company): int
    {
        return (int) round(collect([
            $company->name, $company->location, $company->description, $company->website, $company->logo_url,
        ])->filter()->count() / 5 * 100);
    }

    public function getCompaniesWithVacancyCounts(): Collection
    {
        return $this->repository->getCompaniesWithVacancyCounts();
    }

    public function paginateCompaniesWithVacancyCounts(int $perPage = 20): LengthAwarePaginator
    {
        return $this->repository->paginateWithVacancyCounts($perPage);
    }

    public function findCompanyForUser(User $user): ?Company
    {
        return $this->repository->findCompanyForUser($user);
    }

    public function createForUser(User $user, array $data): Company
    {
        unset($data['user_id']);

        return $this->repository->firstOrCreateForUser($user, $data);
    }

    public function updateCompanyDetails(Company $company, array $data): Company
    {
        return $this->repository->update($company, Arr::only($data, [
            'name', 'description', 'website', 'logo_url', 'location',
        ]));
    }
}
