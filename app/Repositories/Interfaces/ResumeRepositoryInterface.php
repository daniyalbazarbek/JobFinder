<?php

namespace App\Repositories\Interfaces;

use App\Models\Resume;
use App\Models\User;

interface ResumeRepositoryInterface extends BaseRepositoryInterface
{
    public function firstForUser(User $user): ?Resume;

    public function existsForUser(User $user): bool;
}
