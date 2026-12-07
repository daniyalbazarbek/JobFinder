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
     * The stored PDF is private: only the owner and employers with an
     * application from this applicant may download it.
     */
    public function downloadFile(User $user, Resume $resume): bool
    {
        if ($resume->user_id === $user->id) {
            return true;
        }

        if ($user->role !== UserRole::Employer) {
            return false;
        }

        return $resume->applications()
            ->whereHas('vacancy.company', fn ($query) => $query->where('user_id', $user->id))
            ->exists();
    }
}
