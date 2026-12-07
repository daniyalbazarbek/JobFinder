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
}
