<?php

namespace App\Repositories\Interfaces;

use App\Models\Application;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface ConversationRepositoryInterface extends BaseRepositoryInterface
{
    public function getForUser(User $user): Collection;

    public function findForApplication(Application $application): ?Conversation;

    public function firstOrCreateForApplication(Application $application, array $attributes): Conversation;

    public function unreadCountFor(User $user): int;

    public function markReadFor(Conversation $conversation, User $user): int;
}
