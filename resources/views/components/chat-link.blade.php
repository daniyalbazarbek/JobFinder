@props(['unreadCount' => 0])

@auth('api')
    <a href="{{ route('conversations.index') }}"
       class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-blue-300 hover:text-blue-600"
       aria-label="{{ __('chat.nav') }}"
       title="{{ __('chat.nav') }}"
       data-chat-badge
       data-chat-unread-url="{{ route('conversations.unread-count') }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-7l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
        </svg>
        <span data-chat-badge-count
              class="absolute -right-1 -top-1 flex min-w-5 items-center justify-center rounded-full bg-blue-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white {{ $unreadCount > 0 ? '' : 'hidden' }}">
            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
        </span>
    </a>
@endauth
