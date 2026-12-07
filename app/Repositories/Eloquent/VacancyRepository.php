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

    public function paginateActiveVacancies(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        return $this->activeVacanciesQuery($filters)
            ->latest()
            ->paginate($perPage);
    }

    public function getActiveVacancies(array $filters = []): Collection
    {
        return $this->activeVacanciesQuery($filters)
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

    public function getLatestInternships(int $limit): Collection
    {
        return $this->model
            ->newQuery()
            ->with('company')
            ->where('is_active', true)
            ->where('opportunity_type', 'internship')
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

    public function getActiveVacanciesForCompany(Company $company): Collection
    {
        return $this->model
            ->newQuery()
            ->where('company_id', $company->id)
            ->where('is_active', true)
            ->latest()
            ->get();
    }

    public function hasApplications(Vacancy $vacancy): bool
    {
        return $vacancy->applications()->exists();
    }

    /**
     * Build the public catalog query with the supported search filters.
     */
    private function activeVacanciesQuery(array $filters): Builder
    {
        $search = $filters['q'] ?? null;
        $location = $filters['location'] ?? null;
        $employmentType = $filters['employment_type'] ?? null;
        $opportunityType = $filters['opportunity_type'] ?? null;
        $source = $filters['source'] ?? null;
        $salaryMin = $filters['salary_min'] ?? null;
        $salaryMax = $filters['salary_max'] ?? null;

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
            ->when($employmentType, fn (Builder $query, string $type) => $query->where('employment_type', $type))
            ->when($opportunityType, fn (Builder $query, string $type) => $query->where('opportunity_type', $type))
            ->when($source, fn (Builder $query, string $value) => $query->where('source', $value))
            ->when($salaryMin !== null && $salaryMin !== '', function (Builder $query) use ($salaryMin) {
                $query->where(function (Builder $query) use ($salaryMin) {
                    $query
                        ->where('salary_to', '>=', $salaryMin)
                        ->orWhere(function (Builder $query) use ($salaryMin) {
                            $query->whereNull('salary_to')->where('salary_from', '>=', $salaryMin);
                        });
                });
            })
            ->when($salaryMax !== null && $salaryMax !== '', function (Builder $query) use ($salaryMax) {
                $query->where(function (Builder $query) use ($salaryMax) {
                    $query
                        ->where('salary_from', '<=', $salaryMax)
                        ->orWhere(function (Builder $query) use ($salaryMax) {
                            $query->whereNull('salary_from')->where('salary_to', '<=', $salaryMax);
                        });
                });
            });
    }
}
