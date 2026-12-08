<details class="relative" data-header-menu>
    <summary aria-label="{{ __('messages.language') }}" title="{{ __('messages.language') }}"
             class="flex h-10 cursor-pointer list-none items-center gap-1.5 rounded-lg px-2.5 text-xs font-bold uppercase text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 [&::-webkit-details-marker]:hidden">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path stroke-linecap="round" d="M3.5 9h17M3.5 15h17M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/>
        </svg>
        {{ app()->getLocale() }}
        <svg class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
        </svg>
    </summary>

    <div class="absolute right-0 z-50 mt-2 w-44 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-xl">
        @foreach (['ru', 'kk', 'en'] as $locale)
            <form method="POST" action="{{ route('locale.switch', ['locale' => $locale]) }}">
                @csrf
                <button type="submit"
                        class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm transition {{ app()->getLocale() === $locale ? 'bg-blue-50 font-semibold text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span>{{ __('messages.languages.' . $locale) }}</span>
                    @if (app()->getLocale() === $locale)
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    @endif
                </button>
            </form>
        @endforeach
    </div>
</details>
