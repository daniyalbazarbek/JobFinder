<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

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

    public function getCompaniesWithVacancyCounts(): Collection
    {
        return $this->repository->getCompaniesWithVacancyCounts();
    }

    public function findCompanyForUser(User $user): ?Company
    {
        return $this->repository->findCompanyForUser($user);
    }

    public function createForUser(User $user, array $data): Company
    {
        $data['user_id'] = $user->id;

        return $this->repository->create($data);
    }
}
