<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CompanyRepository extends BaseRepository implements CompanyRepositoryInterface
{
    public function __construct(Company $company)
    {
        parent::__construct($company);
    }

    public function allWithVacanciesCount(): Collection
    {
        return $this->model->newQuery()
            ->withCount('vacancies')
            ->latest()
            ->get();
    }
}
