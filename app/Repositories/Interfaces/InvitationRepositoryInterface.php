<?php

namespace App\Repositories\Interfaces;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Vacancy;

interface InvitationRepositoryInterface extends BaseRepositoryInterface
{
    public function firstOrCreateFor(Vacancy $vacancy, User $student, User $headHunter, ?string $message = null): Invitation;
}
