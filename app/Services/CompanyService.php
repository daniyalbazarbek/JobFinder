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

    public function allWithVacanciesCount(): Collection
    {
        return $this->repository->allWithVacanciesCount();
    }

    public function forUser(User $user): ?Company
    {
        return $this->repository->forUser($user);
    }
}
