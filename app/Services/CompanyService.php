<?php

namespace App\Services;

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
}
