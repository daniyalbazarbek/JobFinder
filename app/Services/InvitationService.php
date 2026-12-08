<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Vacancy;
use App\Notifications\InvitationReceived;
use App\Repositories\Interfaces\InvitationRepositoryInterface;

class InvitationService
{
    public function __construct(protected InvitationRepositoryInterface $repository) {}

    public function invite(Vacancy $vacancy, User $student, User $headHunter, ?string $message = null): Invitation
    {
        $invitation = $this->repository->firstOrCreateFor($vacancy, $student, $headHunter, $message);

        if ($invitation->wasRecentlyCreated) {
            $student->notify(new InvitationReceived($invitation));
        }

        return $invitation;
    }
}
