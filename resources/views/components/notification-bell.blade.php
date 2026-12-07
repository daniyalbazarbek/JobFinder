@props(['unreadCount' => 0])

@auth('api')
    <div class="relative"
         data-notification-widget
         data-notification-recent-url="{{ route('notifications.recent') }}"
         data-notification-unread-url="{{ route('notifications.unread-count') }}"
         data-notification-read-all-url="{{ route('notifications.read-all') }}"
         data-notification-empty-text="{{ __('notifications.empty') }}"
         data-notification-loading-text="{{ __('notifications.loading') }}">
        <button type="button"
                data-notification-toggle
                aria-expanded="false"
                aria-haspopup="true"
                aria-label="{{ __('notifications.nav') }}"
                title="{{ __('notifications.nav') }}"
                class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:border-blue-300 hover:text-blue-600 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-100">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 20a2.5 2.5 0 0 1-5 0M6 9a6 6 0 1 1 12 0c0 3.2.6 4.7 1.4 5.8.3.4 0 1.2-.6 1.2H5.2c-.6 0-.9-.8-.6-1.2C5.4 13.7 6 12.2 6 9Z"/>
            </svg>
            <span data-notification-badge
                  data-unread-count
                  class="absolute -right-1 -top-1 flex min-w-5 items-center justify-center rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white {{ $unreadCount > 0 ? '' : 'hidden' }}">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        </button>

        <div data-notification-panel
             class="absolute right-0 z-50 mt-2 hidden w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white text-left shadow-2xl">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3">
                <p class="text-sm font-bold text-slate-950">{{ __('notifications.nav') }}</p>
                <button type="button" data-notification-read-all
                        class="rounded-lg px-2 py-1 text-xs font-semibold text-blue-600 transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-50">
                    {{ __('notifications.mark_all_read') }}
                </button>
            </div>

            <div data-notification-list class="max-h-96 overflow-y-auto">
                <p class="px-4 py-8 text-center text-sm text-slate-500">{{ __('notifications.loading') }}</p>
            </div>

            <a href="{{ route('notifications.index') }}"
               class="block border-t border-slate-100 px-4 py-3 text-center text-xs font-semibold text-blue-600 transition hover:bg-slate-50">
                {{ __('notifications.view_all') }}
            </a>
        </div>
    </div>
@endauth
