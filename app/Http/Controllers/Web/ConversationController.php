<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\StoreMessageRequest;
use App\Models\Application;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\ConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function __construct(protected ConversationService $conversations) {}

    public function start(Application $application): RedirectResponse
    {
        $this->authorize('chat', $application);

        $application->loadMissing('vacancy.company');

        abort_unless($application->vacancy?->company !== null, 404);

        $conversation = $this->conversations->getOrCreateForApplication($application);

        return redirect()->route('conversations.show', $conversation);
    }

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('chat.index', [
            'conversations' => $this->conversations->getConversationsFor($user),
        ]);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        /** @var User $user */
        $user = $request->user();

        $this->conversations->markAsRead($conversation, $user);

        $conversation->load(['application.vacancy.company', 'application.user']);

        $messages = $this->conversations->getLatestMessagesFor($conversation);

        return view('chat.show', [
            'conversation' => $conversation,
            'counterpart' => $conversation->counterpartFor($user),
            'messages' => $messages,
            'lastMessageId' => $messages->last()?->id ?? 0,
            'hasOlderMessages' => $messages->isNotEmpty()
                && $this->conversations->hasOlderMessages($conversation, $messages->first()->id),
            'conversationList' => $this->conversations->getConversationsFor($user),
        ]);
    }

    public function store(StoreMessageRequest $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $this->authorize('send', $conversation);

        /** @var User $user */
        $user = $request->user();

        $message = $this->conversations->sendMessage(
            $conversation,
            $user,
            (string) $request->validated('body'),
        );

        if ($request->wantsJson()) {
            return response()->json(['message' => $this->messagePayload($message)]);
        }

        return back()->with('status', trans('chat.sent'));
    }

    public function feed(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        /** @var User $user */
        $user = $request->user();

        $afterId = max(0, $request->integer('after'));
        $messages = $this->conversations->getMessagesAfter($conversation, $afterId);

        if ($messages->isNotEmpty()) {
            $this->conversations->markAsRead($conversation, $user);
        }

        return response()->json([
            'messages' => $messages->map(fn (Message $message) => $this->messagePayload($message))->values(),
            'last_id' => $messages->last()?->id ?? $afterId,
        ]);
    }

    public function history(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        $beforeId = max(0, $request->integer('before'));
        $messages = $beforeId > 0
            ? $this->conversations->getOlderMessages($conversation, $beforeId)
            : collect();

        return response()->json([
            'messages' => $messages->map(fn (Message $message) => $this->messagePayload($message))->values(),
            'has_more' => $messages->isNotEmpty()
                && $this->conversations->hasOlderMessages($conversation, $messages->first()->id),
            'first_id' => $messages->first()?->id,
        ]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json([
            'count' => $this->conversations->unreadCountFor($user),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function messagePayload(Message $message): array
    {
        $message->loadMissing('sender');

        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender_name' => $message->sender?->name,
            'body' => $message->body,
            'time' => $message->created_at?->format('d.m.Y H:i'),
        ];
    }
}
