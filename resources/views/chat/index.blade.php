@extends('layouts.app')

@section('title', __('chat.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-5xl flex-col gap-4 px-4 py-8 sm:flex-row sm:items-end sm:justify-between sm:px-6 sm:py-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('chat.nav') }}</p>
                    <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('chat.heading') }}</h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">{{ __('chat.intro') }}</p>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($conversations->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-7l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-2xl font-bold text-slate-950">{{ __('chat.empty') }}</h2>
                    <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">{{ __('chat.empty_hint') }}</p>
                    <a href="{{ auth('api')->user()->isEmployer() ? route('employer.applications.index') : route('vacancies.index') }}"
                       class="mt-6 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        {{ auth('api')->user()->isEmployer() ? __('applications.label') : __('vacancies.find') }}
                    </a>
                </div>
            @else
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-5 py-4">
                        <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('chat.inbox') }}</h2>
                    </div>
                    @include('chat._list', ['conversations' => $conversations, 'currentConversationId' => null])
                </div>
            @endif
        </section>
    </div>
@endsection
