<?php

namespace App\Services;

use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VacancyService extends BaseService
{
    public function __construct(VacancyRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }

    public function catalog(): LengthAwarePaginator
    {
        return $this->repository->paginateActive();
    }

    public function showPublic(Vacancy $vacancy): Vacancy
    {
        abort_unless($vacancy->is_active, 404);

        return $vacancy->load('company');
    }
}
