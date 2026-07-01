<?php

namespace App\Repositories\Eloquent;

use App\Models\Resume;
use App\Repositories\Interfaces\VacancyRepositoryInterface;

class ResumeRepository extends BaseRepository implements VacancyRepositoryInterface
{
    public function __construct(Resume $resume)
    {
        parent::__construct($resume);
    }

}
