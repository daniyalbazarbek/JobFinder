<?php

namespace App\Repositories\Eloquent;

use App\Models\Invitation;
use App\Models\User;
use App\Models\Vacancy;
use App\Repositories\Interfaces\InvitationRepositoryInterface;

class InvitationRepository extends BaseRepository implements InvitationRepositoryInterface
{
    public function __construct(Invitation $invitation)
    {
        parent::__construct($invitation);
    }

    public function firstOrCreateFor(Vacancy $vacancy, User $student, User $headHunter, ?string $message = null): Invitation
    {
        return $this->model
            ->newQuery()
            ->firstOrCreate(
                [
                    'vacancy_id' => $vacancy->id,
                    'student_id' => $student->id,
                ],
                [
                    'head_hunter_id' => $headHunter->id,
                    'message' => $message,
                    'status' => 'pending',
                ],
            );
    }
}
