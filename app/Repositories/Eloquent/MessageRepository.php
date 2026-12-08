<?php

namespace App\Repositories\Eloquent;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Repositories\Interfaces\MessageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class MessageRepository extends BaseRepository implements MessageRepositoryInterface
{
    public function __construct(Message $message)
    {
        parent::__construct($message);
    }

    public function getForConversation(Conversation $conversation): Collection
    {
        return $this->model
            ->newQuery()
            ->with('sender')
            ->where('conversation_id', $conversation->id)
            ->orderBy('id')
            ->get();
    }

    public function getLatestForConversation(Conversation $conversation, int $limit): Collection
    {
        return $this->model
            ->newQuery()
            ->with('sender')
            ->where('conversation_id', $conversation->id)
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }

    public function getBefore(Conversation $conversation, int $beforeId, int $limit): Collection
    {
        return $this->model
            ->newQuery()
            ->with('sender')
            ->where('conversation_id', $conversation->id)
            ->where('id', '<', $beforeId)
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values();
    }

    public function hasBefore(Conversation $conversation, int $beforeId): bool
    {
        return $this->model
            ->newQuery()
            ->where('conversation_id', $conversation->id)
            ->where('id', '<', $beforeId)
            ->exists();
    }

    public function getAfter(Conversation $conversation, int $afterId): Collection
    {
        return $this->model
            ->newQuery()
            ->with('sender')
            ->where('conversation_id', $conversation->id)
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get();
    }

    public function createInConversation(Conversation $conversation, User $sender, string $body): Message
    {
        return $conversation->messages()->create([
            'sender_id' => $sender->id,
            'body' => $body,
        ]);
    }
}
