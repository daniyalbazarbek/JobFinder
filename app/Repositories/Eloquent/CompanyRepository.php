<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Models\User;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CompanyRepository extends BaseRepository implements CompanyRepositoryInterface
{
    public function __construct(Company $company)
    {
        parent::__construct($company);
    }

    public function getCompaniesWithVacancyCounts(): Collection
    {
        return $this->model->newQuery()
            ->withCount(['vacancies' => fn ($query) => $query->where('is_active', true)])
            ->latest()
            ->get();
    }

    public function paginateWithVacancyCounts(int $perPage = 20): LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->withCount(['vacancies' => fn ($query) => $query->where('is_active', true)])
            ->latest()
            ->paginate($perPage);
    }

    public function findCompanyForUser(User $user): ?Company
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->first();
    }

    public function firstOrCreateForUser(User $user, array $data): Company
    {
        return $this->model
            ->newQuery()
            ->firstOrCreate(['user_id' => $user->id], $data);
    }
}
