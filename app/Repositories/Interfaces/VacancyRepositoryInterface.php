<?php

namespace App\Repositories\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface VacancyRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateActive(int $perPage = 12): LengthAwarePaginator;
}
