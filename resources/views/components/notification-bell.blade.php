@props(['unreadCount' => 0])

@auth('api')
    <a href="{{ route('notifications.index') }}"
       class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-blue-300 hover:text-blue-600"
       aria-label="{{ __('notifications.nav') }}"
       title="{{ __('notifications.nav') }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 20a2.5 2.5 0 0 1-5 0M6 9a6 6 0 1 1 12 0c0 3.2.6 4.7 1.4 5.8.3.4 0 1.2-.6 1.2H5.2c-.6 0-.9-.8-.6-1.2C5.4 13.7 6 12.2 6 9Z"/>
        </svg>
        @if ($unreadCount > 0)
            <span data-unread-count
                  class="absolute -right-1 -top-1 flex min-w-5 items-center justify-center rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif
    </a>
@endauth
