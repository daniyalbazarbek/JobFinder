@extends('layouts.app')

@section('title', __('chat.title'))

@section('content')
    @php($currentUser = auth('api')->user())
    @php($application = $conversation->application)
    @php($vacancy = $application?->vacancy)
    @php($company = $vacancy?->company)

    <div class="bg-slate-50">
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
                <a href="{{ route('conversations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                    </svg>
                    {{ __('chat.back') }}
                </a>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
            <div class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
                <aside class="hidden min-w-0 lg:block">
                    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-5 py-4">
                            <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('chat.inbox') }}</h2>
                        </div>
                        @include('chat._list', ['conversations' => $conversationList, 'currentConversationId' => $conversation->id])
                    </div>
                </aside>

                <div class="min-w-0">
                    <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm"
                             data-chat
                             data-chat-feed="{{ route('conversations.feed', $conversation) }}"
                             data-chat-store="{{ route('conversations.store', $conversation) }}"
                             data-chat-user="{{ $currentUser->id }}"
                             data-chat-last-id="{{ $lastMessageId }}"
                             data-chat-first-id="{{ $messages->first()?->id ?? 0 }}"
                             data-chat-history-url="{{ route('conversations.history', $conversation) }}">
                        <header class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
                            <div class="flex min-w-0 items-center gap-4">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-base font-bold text-blue-700">
                                    {{ mb_strtoupper(mb_substr($counterpart?->name ?? '?', 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <h1 class="break-words text-xl font-bold text-slate-950">{{ $counterpart?->name ?? __('chat.counterpart') }}</h1>
                                    <p class="mt-0.5 truncate text-sm text-slate-500">
                                        {{ $counterpart?->isEmployer() ? __('enums.user_roles.employer') : __('enums.user_roles.applicant') }}
                                        @if ($company)
                                            · {{ $company->name }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="min-w-0 text-sm sm:text-right">
                                <p class="text-xs font-medium uppercase tracking-[0.16em] text-slate-400">{{ __('chat.vacancy') }}</p>
                                @if ($vacancy)
                                    <div class="mt-1 flex flex-wrap items-center gap-2 sm:justify-end">
                                        @if ($vacancy->trashed())
                                            <span class="break-words font-semibold text-slate-700">{{ $vacancy->title }}</span>
                                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">{{ __('chat.vacancy_deleted') }}</span>
                                        @else
                                            <a href="{{ route('vacancies.show', $vacancy) }}" class="break-words font-semibold text-blue-600 transition hover:text-blue-700">
                                                {{ $vacancy->title }}
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <p class="mt-1 font-semibold text-slate-700">{{ __('chat.vacancy_deleted') }}</p>
                                @endif
                                @if ($application)
                                    <div class="mt-2 sm:flex sm:justify-end">
                                        <x-application-status :status="$application->status" />
                                    </div>
                                @endif
                            </div>
                        </header>

                        @if (session('status'))
                            <div class="border-b border-emerald-100 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-800 sm:px-6">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($hasOlderMessages)
                            <div class="border-b border-slate-100 bg-white px-4 py-2 text-center sm:px-6">
                                <button type="button" data-chat-history
                                        class="rounded-lg px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-50 disabled:cursor-not-allowed disabled:opacity-60">
                                    {{ __('chat.load_older') }}
                                </button>
                            </div>
                        @endif

                        <div data-chat-messages class="max-h-[60vh] min-h-[280px] space-y-3 overflow-y-auto bg-slate-50/70 p-4 sm:p-6">
                            @if ($messages->isEmpty())
                                <div data-chat-empty class="flex h-full min-h-[240px] items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-white px-5 py-10 text-center text-sm text-slate-500">
                                    {{ __('chat.no_messages') }}
                                </div>
                            @endif

                            @foreach ($messages as $message)
                                @include('chat._message', [
                                    'message' => $message,
                                    'isOwn' => $message->sender_id === $currentUser->id,
                                ])
                            @endforeach
                        </div>

                        <div class="border-t border-slate-100 p-4 sm:p-6">
                            @error('body')
                                <p class="mb-3 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-medium text-red-700">{{ $message }}</p>
                            @enderror

                            <form method="POST" action="{{ route('conversations.store', $conversation) }}" data-chat-form>
                                @csrf
                                <label for="chat-body" class="sr-only">{{ __('chat.placeholder') }}</label>
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                                    <textarea id="chat-body" name="body" rows="2" maxlength="2000" required
                                              data-chat-input
                                              placeholder="{{ __('chat.placeholder') }}"
                                              class="min-h-11 w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('body') }}</textarea>
                                    <button type="submit" data-chat-submit
                                            class="min-h-11 shrink-0 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">
                                        {{ __('chat.send') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>
@endsection
