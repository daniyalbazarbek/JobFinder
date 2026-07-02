<?php

namespace App\Services;

use App\Repositories\Interfaces\VacancyRepositoryInterface;

class VacancyService extends BaseService
{
    public function __construct(VacancyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
