@extends('layouts.app')

@section('title', __('notifications.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-5xl flex-col gap-5 px-4 py-8 sm:flex-row sm:items-end sm:justify-between sm:px-6 sm:py-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('notifications.nav') }}</p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('notifications.heading') }}</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">{{ __('notifications.intro') }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex rounded-xl bg-slate-100 p-1" role="tablist" aria-label="{{ __('notifications.nav') }}">
                        <a href="{{ route('notifications.index') }}"
                           role="tab"
                           aria-selected="{{ $filter === 'all' ? 'true' : 'false' }}"
                           class="rounded-lg px-3 py-2 text-xs font-semibold transition {{ $filter === 'all' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                            {{ __('notifications.all') }}
                        </a>
                        <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
                           role="tab"
                           aria-selected="{{ $filter === 'unread' ? 'true' : 'false' }}"
                           class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold transition {{ $filter === 'unread' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                            {{ __('notifications.unread_tab') }}
                            @if ($unreadCount > 0)
                                <span class="rounded-full bg-blue-600 px-1.5 py-0.5 text-[10px] font-bold text-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                            @endif
                        </a>
                    </div>

                    @if ($unreadCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">
                                {{ __('notifications.mark_all_read') }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
            @if ($notifications->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.5 20a2.5 2.5 0 0 1-5 0M6 9a6 6 0 1 1 12 0c0 3.2.6 4.7 1.4 5.8.3.4 0 1.2-.6 1.2H5.2c-.6 0-.9-.8-.6-1.2C5.4 13.7 6 12.2 6 9Z"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-2xl font-bold text-slate-950">
                        {{ $filter === 'unread' ? __('notifications.empty_unread') : __('notifications.empty') }}
                    </h2>
                    <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">
                        {{ $filter === 'unread' ? __('notifications.empty_unread_hint') : __('notifications.empty_hint') }}
                    </p>
                    @if ($filter === 'unread')
                        <a href="{{ route('notifications.index') }}"
                           class="mt-6 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                            {{ __('notifications.all') }}
                        </a>
                    @endif
                </div>
            @else
                <div class="space-y-3" aria-live="polite">
                    @foreach ($notifications as $notification)
                        @php($data = $notification->data)
                        @php($kind = $data['kind'] ?? 'application_status')
                        @php($isChat = $kind === 'chat_message')
                        @php($isInvitation = $kind === 'invitation')
                        <article data-notification-id="{{ $notification->id }}"
                                 class="rounded-2xl border p-5 shadow-sm transition {{ $notification->read_at === null ? 'border-blue-200 bg-blue-50/60' : 'border-slate-200 bg-white' }}">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $isInvitation ? 'bg-indigo-50 text-indigo-700' : ($isChat ? 'bg-cyan-50 text-cyan-700' : 'bg-emerald-50 text-emerald-700') }}">
                                        @if ($isInvitation)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <circle cx="9" cy="8" r="3.5"/>
                                                <path stroke-linecap="round" d="M2.5 20a6.5 6.5 0 0 1 13 0M17 8.5a3 3 0 0 1 0 6M19 20a6 6 0 0 0-2.2-4.6"/>
                                            </svg>
                                        @elseif ($isChat)
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-7l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                                            </svg>
                                        @else
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                            </svg>
                                        @endif
                                    </span>

                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-bold text-slate-950">
                                                {{ $data['title'] ?? ($isInvitation ? __('notifications.internship_invitation.title') : ($isChat ? __('notifications.new_message.title') : __('notifications.application_status.title'))) }}
                                            </p>
                                            @if ($notification->read_at === null)
                                                <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-white">{{ __('notifications.unread') }}</span>
                                            @else
                                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-500">{{ __('notifications.read') }}</span>
                                            @endif
                                            @if (isset($data['status_label']))
                                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">{{ $data['status_label'] }}</span>
                                            @endif
                                        </div>

                                        <p class="mt-2 break-words text-sm font-medium leading-6 text-slate-900">
                                            {{ $data['message'] ?? '' }}
                                        </p>

                                        @if (! empty($data['preview']))
                                            <p class="mt-2 break-words rounded-xl bg-slate-50 px-3 py-2 text-sm leading-6 text-slate-600">
                                                {{ $data['preview'] }}
                                            </p>
                                        @endif

                                        <div class="mt-3 flex flex-wrap items-center gap-3">
                                            @if (! empty($data['url']))
                                                <a href="{{ route('notifications.open', $notification->id) }}"
                                                   class="inline-flex text-sm font-semibold text-blue-700 transition hover:text-blue-800">
                                                    {{ $data['action_label'] ?? __('notifications.application_status.mail_action') }}
                                                </a>
                                            @endif
                                            <time class="text-xs font-medium text-slate-400"
                                                  datetime="{{ $notification->created_at->toIso8601String() }}"
                                                  title="{{ $notification->created_at->format('d.m.Y H:i') }}">
                                                {{ $notification->created_at->diffForHumans() }}
                                            </time>
                                        </div>
                                    </div>
                                </div>

                                @if ($notification->read_at === null)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-xl border border-blue-200 bg-white px-3.5 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-50">
                                            {{ __('notifications.mark_read') }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($notifications->hasPages())
                    <div class="mt-8 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                        {{ $notifications->appends(['filter' => $filter])->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection
