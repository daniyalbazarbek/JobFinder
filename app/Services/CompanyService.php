<?php

namespace App\Services;

use App\Repositories\Interfaces\CompanyRepositoryInterface;

class CompanyService extends BaseService
{
    public function __construct(CompanyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
