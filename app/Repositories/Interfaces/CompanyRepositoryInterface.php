<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface CompanyRepositoryInterface extends BaseRepositoryInterface
{
    public function allWithVacanciesCount(): Collection;
}
