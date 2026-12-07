@php($currentUser = auth('api')->user())

<div class="divide-y divide-slate-100">
    @foreach ($conversations as $item)
        @php($counterpart = $item->counterpartFor($currentUser))
        @php($vacancy = $item->application?->vacancy)
        @php($lastMessage = $item->latestMessage)
        @php($unread = (int) ($item->unread_count ?? 0))
        <a href="{{ route('conversations.show', $item) }}"
           class="block px-4 py-4 transition {{ (($currentConversationId ?? null) === $item->id) ? 'bg-blue-50/70' : 'hover:bg-slate-50' }}">
            <div class="flex items-start gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                    {{ mb_strtoupper(mb_substr($counterpart?->name ?? '?', 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="truncate font-semibold text-slate-900">{{ $counterpart?->name ?? __('chat.counterpart') }}</p>
                        @if ($lastMessage)
                            <span class="shrink-0 text-[11px] text-slate-400">{{ $lastMessage->created_at?->format('d.m.Y') }}</span>
                        @endif
                    </div>
                    <p class="mt-0.5 truncate text-xs text-slate-500">
                        {{ __('chat.vacancy') }}: {{ $vacancy?->title ?? __('chat.vacancy_deleted') }}
                    </p>
                    <div class="mt-1 flex items-center justify-between gap-2">
                        <p class="truncate text-sm {{ $unread > 0 ? 'font-semibold text-slate-800' : 'text-slate-500' }}">
                            {{ $lastMessage ? \Illuminate\Support\Str::limit($lastMessage->body, 80) : __('chat.no_messages') }}
                        </p>
                        @if ($unread > 0)
                            <span class="shrink-0 rounded-full bg-blue-600 px-2 py-0.5 text-[11px] font-bold text-white">
                                {{ $unread > 9 ? '9+' : $unread }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </a>
    @endforeach
</div>
