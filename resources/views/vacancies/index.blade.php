@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('title', __('vacancies.page_title'))

@section('content')
    <div class="bg-slate-50">
        <section class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('vacancies.catalog') }}</p>
                        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-5xl">{{ __('vacancies.heading') }}</h1>
                        <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                            {{ __('vacancies.intro') }}
                        </p>
                    </div>
                    <div class="max-w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 sm:w-fit">
                        <span class="block text-2xl font-bold text-slate-950">{{ $vacancies->total() }}</span>
                        <span class="text-sm text-slate-500">{{ trans_choice('vacancies.active_count', $vacancies->total(), ['count' => $vacancies->total()]) }}</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
            <form method="GET" action="{{ route('vacancies.index') }}"
                  class="mb-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px_auto]">
                <input
                    type="search"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="{{ __('vacancies.search_placeholder') }}"
                    aria-label="{{ __('vacancies.search_placeholder') }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <input
                    type="search"
                    name="location"
                    value="{{ $filters['location'] }}"
                    placeholder="{{ __('messages.city') }}"
                    aria-label="{{ __('messages.city') }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <button type="submit"
                        class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                    {{ __('messages.search') }}
                </button>
            </form>

            @if ($vacancies->isEmpty())
                <div
                    class="overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm sm:py-20">
                    <div
                        class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7m-9.5 0h13A1.5 1.5 0 0 1 20 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-9A1.5 1.5 0 0 1 5.5 7Z"/>
                            <path stroke-linecap="round" d="M4 12h16"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-2xl font-bold text-slate-950">
                        {{ $filters['q'] || $filters['location'] ? __('vacancies.not_found') : __('vacancies.none_new') }}
                    </h2>
                    <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">
                        @if ($filters['q'] || $filters['location'])
                            {{ __('vacancies.search_hint') }}
                        @else
                            {{ __('vacancies.none_hint') }}
                        @endif
                    </p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($vacancies as $vacancy)
                        <article
                            class="group relative rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-lg hover:shadow-slate-200/70 sm:p-7">
                            <div class="flex items-start gap-3 sm:gap-5">
                                <x-company-avatar :company="$vacancy->company"/>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="min-w-0">
                                             <h2 class="break-words text-xl font-bold leading-snug text-slate-950 transition group-hover:text-blue-700 sm:text-2xl">
                                                <a href="{{ route('vacancies.show', $vacancy) }}"
                                                   class="after:absolute after:inset-0">
                                                    {{ $vacancy->title }}
                                                </a>
                                            </h2>
                                             <p class="mt-1.5 break-words font-medium text-slate-500">{{ $vacancy->company->name }}</p>
                                        </div>
                                        <time class="shrink-0 text-xs font-medium text-slate-400"
                                              datetime="{{ $vacancy->created_at->toDateString() }}">
                                            {{ $vacancy->created_at->format('d.m.Y') }}
                                        </time>
                                    </div>

                                    <p class="mt-5 text-xl font-bold text-slate-950">
                                        @if ($vacancy->salary_from && $vacancy->salary_to)
                                            {{ number_format($vacancy->salary_from, 0, '.', ' ') }}
                                            –{{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency }}
                                        @elseif ($vacancy->salary_from)
                                            {{ __('vacancies.salary_from', ['amount' => number_format($vacancy->salary_from, 0, '.', ' '), 'currency' => $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency]) }}
                                        @elseif ($vacancy->salary_to)
                                            {{ __('vacancies.salary_to', ['amount' => number_format($vacancy->salary_to, 0, '.', ' '), 'currency' => $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency]) }}
                                        @else
                                            <span
                                                class="text-base font-semibold text-slate-500">{{ __('vacancies.salary_not_specified') }}</span>
                                        @endif
                                    </p>

                                    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-600">
                                        <span class="inline-flex items-center gap-2">
                                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M4 8.5A1.5 1.5 0 0 1 5.5 7h13A1.5 1.5 0 0 1 20 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-9ZM9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7"/>
                                            </svg>
                                            {{ __('enums.employment_types.' . $vacancy->employment_type->value) }}
                                        </span>
                                        @if ($vacancy->location)
                                            <span class="inline-flex min-w-0 items-center gap-2 break-words">
                                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                                    <circle cx="12" cy="10" r="2.5"/>
                                                </svg>
                                                {{ $vacancy->location }}
                                            </span>
                                        @endif
                                    </div>

                                    @if ($vacancy->description)
                                        <p class="mt-4 hidden max-w-3xl break-words text-sm leading-6 text-slate-600 sm:block">
                                            {{ Str::limit(strip_tags($vacancy->description), 180) }}
                                        </p>
                                    @endif

                                    <div class="mt-6 flex flex-wrap items-center gap-3">
                                        <span
                                            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition group-hover:bg-blue-700">
                                            {{ __('vacancies.view') }}
                                            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($vacancies->hasPages())
                    <div class="mt-10 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                        {{ $vacancies->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection
