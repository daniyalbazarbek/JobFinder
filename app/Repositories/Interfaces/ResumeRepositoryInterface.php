<?php

namespace App\Repositories\Interfaces;

use App\Models\Resume;
use App\Models\User;

interface ResumeRepositoryInterface extends BaseRepositoryInterface
{
    public function findResumeForUser(User $user): ?Resume;

    public function resumeExistsForUser(User $user): bool;
}
