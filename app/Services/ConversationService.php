<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewChatMessage;
use App\Repositories\Interfaces\ConversationRepositoryInterface;
use App\Repositories\Interfaces\MessageRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ConversationService
{
    public function __construct(
        protected ConversationRepositoryInterface $conversations,
        protected MessageRepositoryInterface $messages,
    ) {}

    public function getOrCreateForApplication(Application $application): Conversation
    {
        $application->loadMissing(['vacancy.company', 'user']);

        $employerId = $application->vacancy?->company?->user_id;

        if ($employerId === null) {
            throw new \RuntimeException('Application does not have an employer to chat with.');
        }

        return $this->conversations->firstOrCreateForApplication($application, [
            'applicant_id' => $application->user_id,
            'employer_id' => $employerId,
        ]);
    }

    public function getConversationsFor(User $user): Collection
    {
        return $this->conversations->getForUser($user);
    }

    public function getMessagesFor(Conversation $conversation): Collection
    {
        return $this->messages->getForConversation($conversation);
    }

    public function getLatestMessagesFor(Conversation $conversation, int $limit = 50): Collection
    {
        return $this->messages->getLatestForConversation($conversation, $limit);
    }

    public function getOlderMessages(Conversation $conversation, int $beforeId, int $limit = 50): Collection
    {
        return $this->messages->getBefore($conversation, $beforeId, $limit);
    }

    public function hasOlderMessages(Conversation $conversation, int $beforeId): bool
    {
        return $this->messages->hasBefore($conversation, $beforeId);
    }

    public function getMessagesAfter(Conversation $conversation, int $afterId): Collection
    {
        return $this->messages->getAfter($conversation, $afterId);
    }

    public function sendMessage(Conversation $conversation, User $sender, string $body): Message
    {
        $this->assertParticipant($conversation, $sender);

        $message = DB::transaction(function () use ($conversation, $sender, $body): Message {
            $message = $this->messages->createInConversation($conversation, $sender, $body);

            $conversation->forceFill(['last_message_at' => now()])->save();

            return $message;
        });

        $recipient = $conversation->counterpartFor($sender);

        $recipient?->notify(new NewChatMessage($conversation, $message, $sender));

        return $message;
    }

    public function markAsRead(Conversation $conversation, User $user): int
    {
        $this->assertParticipant($conversation, $user);

        return $this->conversations->markReadFor($conversation, $user);
    }

    public function unreadCountFor(User $user): int
    {
        return $this->conversations->unreadCountFor($user);
    }

    public function assertParticipant(Conversation $conversation, User $user): void
    {
        if (! $conversation->isParticipant($user)) {
            throw new AuthorizationException(trans('auth.forbidden'));
        }
    }
}
