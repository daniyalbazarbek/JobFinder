<?php

namespace App\Repositories\Interfaces;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ResumeRepositoryInterface extends BaseRepositoryInterface
{
    public function findResumeForUser(User $user): ?Resume;

    public function resumeExistsForUser(User $user): bool;

    public function paginateActive(int $perPage = 20): LengthAwarePaginator;

    public function paginateOpenToOffers(array $filters = [], int $perPage = 12): LengthAwarePaginator;
}
