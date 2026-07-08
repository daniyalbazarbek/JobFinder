<?php

namespace App\Repositories\Eloquent;

use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;

class VacancyRepository extends BaseRepository implements VacancyRepositoryInterface
{
    public function __construct(Vacancy $vacancy)
    {
        parent::__construct($vacancy);
    }
}
