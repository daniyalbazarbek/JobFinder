<?php

namespace App\Repositories\Eloquent;

use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VacancyRepository extends BaseRepository implements VacancyRepositoryInterface
{
    public function __construct(Vacancy $vacancy)
    {
        parent::__construct($vacancy);
    }

    public function paginateActive(int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with('company')
            ->where('is_active', true)
            ->latest()
            ->paginate($perPage);
    }
}
