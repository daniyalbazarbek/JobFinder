<?php

namespace App\Repositories\Eloquent;

use App\Models\Application;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Repositories\Interfaces\ConversationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ConversationRepository extends BaseRepository implements ConversationRepositoryInterface
{
    public function __construct(Conversation $conversation)
    {
        parent::__construct($conversation);
    }

    public function getForUser(User $user): Collection
    {
        return $this->model
            ->newQuery()
            ->with([
                'application.vacancy.company',
                'applicant',
                'employer',
                'latestMessage.sender',
            ])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')])
            ->where(fn ($query) => $query
                ->where('applicant_id', $user->id)
                ->orWhere('employer_id', $user->id))
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();
    }

    public function findForApplication(Application $application): ?Conversation
    {
        return $this->model
            ->newQuery()
            ->where('application_id', $application->id)
            ->first();
    }

    public function firstOrCreateForApplication(Application $application, array $attributes): Conversation
    {
        return $this->model
            ->newQuery()
            ->firstOrCreate(['application_id' => $application->id], $attributes);
    }

    public function unreadCountFor(User $user): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', fn ($query) => $query
                ->where('applicant_id', $user->id)
                ->orWhere('employer_id', $user->id))
            ->count();
    }

    public function markReadFor(Conversation $conversation, User $user): int
    {
        return Message::query()
            ->where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
