<?php

namespace App\Services;

use App\Repositories\Interfaces\ResumeRepositoryInterface;

class ResumeService extends BaseService
{
    public function __construct(ResumeRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}
