<?php

namespace App\Repositories\Eloquent;

use App\Models\Resume;
use App\Models\User;
use App\Repositories\Interfaces\ResumeRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ResumeRepository extends BaseRepository implements ResumeRepositoryInterface
{
    public function __construct(Resume $resume)
    {
        parent::__construct($resume);
    }

    public function findResumeForUser(User $user): ?Resume
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->first();
    }

    public function resumeExistsForUser(User $user): bool
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->id)
            ->exists();
    }

    public function paginateActive(int $perPage = 20): LengthAwarePaginator
    {
        return $this->model
            ->newQuery()
            ->with(['experiences', 'educations'])
            ->where('is_active', true)
            ->latest()
            ->paginate($perPage);
    }

    public function paginateOpenToOffers(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $university = $filters['university'] ?? null;
        $studyProgram = $filters['study_program'] ?? null;
        $studyYear = $filters['study_year'] ?? null;
        $city = $filters['city'] ?? null;
        $skill = $filters['skill'] ?? null;

        return $this->model
            ->newQuery()
            ->with(['user', 'experiences', 'educations'])
            ->where('is_active', true)
            ->where('open_to_offers', true)
            ->when($university, fn ($query, string $value) => $query->whereLike('university', "%{$value}%"))
            ->when($studyProgram, fn ($query, string $value) => $query->whereLike('study_program', "%{$value}%"))
            ->when($studyYear, fn ($query, int $value) => $query->where('study_year', $value))
            ->when($city, fn ($query, string $value) => $query->whereLike('city', "%{$value}%"))
            ->when($skill, fn ($query, string $value) => $query->whereJsonContains('skills', $value))
            ->latest()
            ->paginate($perPage);
    }
}
