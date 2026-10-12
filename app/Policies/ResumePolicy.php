<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Resume;
use App\Models\User;

class ResumePolicy
{
    public function update(User $user, Resume $resume): bool
    {
        return $resume->user_id === $user->id;
    }

    public function delete(User $user, Resume $resume): bool
    {
        return $resume->user_id === $user->id;
    }

    /**
     * The stored PDF is private: only the owner and employers (who review
     * applicants) may download it.
     */
    public function downloadFile(User $user, Resume $resume): bool
    {
        return $resume->user_id === $user->id || $user->role === UserRole::Employer;
    }
}
