<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Repositories\Interfaces\VacancyRepositoryInterface;

class CompanyRepository extends BaseRepository implements VacancyRepositoryInterface
{
    public function __construct(Company $company)
    {
        parent::__construct($company);
    }
}
