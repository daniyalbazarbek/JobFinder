<?php

namespace App\Repositories\Interfaces;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface MessageRepositoryInterface extends BaseRepositoryInterface
{
    public function getForConversation(Conversation $conversation): Collection;

    public function getAfter(Conversation $conversation, int $afterId): Collection;

    public function createInConversation(Conversation $conversation, User $sender, string $body): Message;
}
