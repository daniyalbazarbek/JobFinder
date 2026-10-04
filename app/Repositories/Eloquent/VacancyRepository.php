<?php

namespace App\Repositories\Eloquent;

use App\Models\Company;
use App\Models\Vacancy;
use App\Repositories\Interfaces\VacancyRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class VacancyRepository extends BaseRepository implements VacancyRepositoryInterface
{
    public function __construct(Vacancy $vacancy)
    {
        parent::__construct($vacancy);
    }

    public function paginateActiveVacancies(?string $search = null, ?string $location = null, int $perPage = 12): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with('company')
            ->where('is_active', true)
            ->when($search, function (Builder $query, string $search) {
                $term = "%{$search}%";

                $query->where(function (Builder $query) use ($term) {
                    $query
                        ->whereLike('title', $term)
                        ->orWhereLike('description', $term)
                        ->orWhereHas('company', fn (Builder $query) => $query->whereLike('name', $term));
                });
            })
            ->when($location, fn (Builder $query, string $location) => $query->whereLike('location', "%{$location}%"))
            ->latest()
            ->paginate($perPage);
    }

    public function getActiveVacancies(): Collection
    {
        return $this->model
            ->newQuery()
            ->with('company')
            ->where('is_active', true)
            ->latest()
            ->get();
    }

    public function getLatestVacancies(int $limit): Collection
    {
        return $this->model
            ->newQuery()
            ->with('company')
            ->where('is_active', true)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getVacanciesForCompany(Company $company): Collection
    {
        return $this->model
            ->newQuery()
            ->withCount('applications')
            ->where('company_id', $company->id)
            ->latest()
            ->get();
    }
}
