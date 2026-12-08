@extends('layouts.app')

@section('title', __('favorites.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('favorites.nav') }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('favorites.heading') }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">{{ __('favorites.intro') }}</p>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
            @if ($favorites->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-3.75L6 21V4.5Z"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-2xl font-bold text-slate-950">{{ __('favorites.empty') }}</h2>
                    <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">{{ __('favorites.empty_hint') }}</p>
                    <a href="{{ route('vacancies.index') }}"
                       class="mt-6 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        {{ __('vacancies.find') }}
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($favorites as $favorite)
                        @php($vacancy = $favorite->vacancy)
                        <article class="relative rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex min-w-0 gap-4">
                                    <x-vacancy-company-avatar :vacancy="$vacancy" size="sm" />
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            @if ($vacancy->trashed())
                                                <h2 class="break-words text-lg font-bold text-slate-900">{{ $vacancy->title }}</h2>
                                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">{{ __('favorites.deleted_vacancy') }}</span>
                                            @else
                                                <h2 class="break-words text-lg font-bold text-slate-900">
                                                    <a href="{{ route('vacancies.show', $vacancy) }}" class="transition hover:text-blue-700">{{ $vacancy->title }}</a>
                                                </h2>
                                            @endif
                                        </div>
                                        <p class="mt-1 break-words text-sm text-slate-500">
                                            {{ $vacancy->displayCompanyName() }}
                                            @if ($vacancy->location)
                                                · {{ $vacancy->location }}
                                            @endif
                                        </p>
                                        <p class="mt-3 text-xs font-medium text-slate-400">
                                            {{ __('favorites.saved_on') }} {{ $favorite->created_at->format('d.m.Y') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center gap-2">
                                    @if (! $vacancy->trashed())
                                        <a href="{{ route('vacancies.show', $vacancy) }}"
                                           class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                            {{ __('vacancies.view') }}
                                        </a>
                                    @endif
                                    <x-favorite-button :vacancy="$vacancy" :is-favorite="true" />
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
