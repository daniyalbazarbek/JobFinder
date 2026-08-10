<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    public function updateStatus(User $user, Application $application): bool
    {
        return $application->vacancy->company->user_id === $user->id;
    }

    public function delete(User $user, Application $application): bool
    {
        return $application->vacancy->company->user_id === $user->id;
    }
}
