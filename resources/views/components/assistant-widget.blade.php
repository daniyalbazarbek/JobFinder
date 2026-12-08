@php
    $currentVacancy = request()->routeIs('vacancies.show') ? request()->route('vacancy') : null;
@endphp

<div id="assistant-widget" data-assistant
     data-endpoint="{{ route('assistant.ask') }}"
     data-csrf="{{ csrf_token() }}"
     data-vacancy-id="{{ $currentVacancy instanceof \App\Models\Vacancy ? $currentVacancy->id : '' }}"
     class="fixed inset-x-4 bottom-4 z-40 flex flex-col items-end gap-3 sm:inset-x-auto sm:bottom-6 sm:right-6">

    <section id="assistant-panel" data-assistant-panel
             role="dialog" aria-modal="false" aria-labelledby="assistant-title"
             class="hidden h-[min(540px,calc(100dvh-7rem))] w-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl sm:w-[390px]">
        <header class="flex items-start justify-between gap-3 bg-slate-950 px-5 py-4 text-white">
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    <h2 id="assistant-title" class="truncate text-sm font-bold">{{ __('assistant.title') }}</h2>
                </div>
                <p class="mt-0.5 text-xs text-slate-400">{{ __('assistant.subtitle') }}</p>
            </div>
            <div class="flex shrink-0 items-center gap-1">
                <button type="button" data-assistant-clear aria-label="{{ __('assistant.clear') }}" title="{{ __('assistant.clear') }}"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-300 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/40">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M10 11v6M14 11v6M6 7l1 12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1l1-12M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                    </svg>
                </button>
                <button type="button" data-assistant-close aria-label="{{ __('assistant.close') }}"
                        class="flex h-9 w-9 items-center justify-center rounded-lg text-slate-300 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-white/40">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                    </svg>
                </button>
            </div>
        </header>

        <div data-assistant-messages aria-live="polite"
             class="flex-1 space-y-3 overflow-y-auto bg-slate-50 px-4 py-4 text-sm">
            <div data-assistant-greeting
                 class="mr-auto max-w-[90%] whitespace-pre-line break-words rounded-2xl rounded-bl-md border border-slate-200 bg-white px-4 py-2.5 text-slate-700">
                {{ __('assistant.greeting') }}
            </div>
            <div data-assistant-suggestions class="flex flex-wrap gap-2 pt-1">
                @foreach (__('assistant.suggestions') as $suggestion)
                    <button type="button" data-assistant-suggestion="{{ $suggestion }}"
                            class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-left text-xs font-medium text-slate-600 transition hover:border-blue-300 hover:text-blue-700">
                        {{ $suggestion }}
                    </button>
                @endforeach
            </div>
        </div>

        <form data-assistant-form class="border-t border-slate-200 bg-white p-3">
            <div class="flex items-end gap-2">
                <label for="assistant-input" class="sr-only">{{ __('assistant.placeholder') }}</label>
                <input id="assistant-input" data-assistant-input type="text" maxlength="1000" autocomplete="off"
                       placeholder="{{ __('assistant.placeholder') }}"
                       class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                <button type="submit" data-assistant-send aria-label="{{ __('assistant.send') }}"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200 disabled:cursor-not-allowed disabled:opacity-60">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4 4 16 8-16 8 3-8-3-8Z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12h13"/>
                    </svg>
                </button>
            </div>
            <p class="mt-2 px-1 text-[11px] leading-4 text-slate-400">{{ __('assistant.disclaimer') }}</p>
        </form>
    </section>

    <button type="button" data-assistant-toggle aria-expanded="false" aria-controls="assistant-panel"
            aria-label="{{ __('assistant.open') }}"
            class="inline-flex items-center gap-2 rounded-full bg-blue-600 px-5 py-3.5 text-sm font-semibold text-white shadow-xl shadow-blue-600/30 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12a7.5 7.5 0 0 1-10.9 6.7L4 20l1.3-4.1A7.5 7.5 0 1 1 20 12Z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 12h.01M12 12h.01M15.5 12h.01"/>
        </svg>
        <span>{{ __('assistant.title') }}</span>
    </button>
</div>

@php
    $assistantI18n = [
        'typing' => __('assistant.typing'),
        'error' => __('assistant.error'),
        'unavailable' => __('assistant.unavailable'),
        'rateLimited' => __('assistant.rate_limited'),
        'send' => __('assistant.send'),
        'greeting' => __('assistant.greeting'),
        'match' => __('assistant.match'),
    ];
@endphp
<script type="application/json" id="assistant-i18n">{!! json_encode($assistantI18n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
