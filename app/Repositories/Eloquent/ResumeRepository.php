<?php

namespace App\Repositories\Eloquent;

use App\Models\Resume;
use App\Models\User;
use App\Repositories\Interfaces\ResumeRepositoryInterface;

class ResumeRepository extends BaseRepository implements ResumeRepositoryInterface
{
    public function __construct(Resume $resume)
    {
        parent::__construct($resume);
    }

    public function firstForUser(User $user): ?Resume
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->getKey())
            ->first();
    }

    public function existsForUser(User $user): bool
    {
        return $this->model
            ->newQuery()
            ->where('user_id', $user->getKey())
            ->exists();
    }
}
