<?php

namespace App\Services;

use App\Repositories\Interfaces\ApplicationRepositoryInterface;

class ApplicationService extends BaseService
{
    public function __construct(ApplicationRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
