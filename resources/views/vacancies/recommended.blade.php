@extends('layouts.app')

@section('title', __('recommendations.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
            <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('vacancies.for_you') }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('recommendations.heading') }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">{{ __('recommendations.intro') }}</p>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
            @if ($resume === null)
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <h2 class="text-2xl font-bold text-slate-950">{{ __('recommendations.no_resume') }}</h2>
                    <a href="{{ route('resumes.create') }}"
                       class="mt-6 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        {{ __('recommendations.create_resume') }}
                    </a>
                </div>
            @elseif (empty($resume->skills))
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <h2 class="text-2xl font-bold text-slate-950">{{ __('recommendations.no_skills') }}</h2>
                    <a href="{{ route('resumes.edit', $resume) }}"
                       class="mt-6 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        {{ __('recommendations.add_skills') }}
                    </a>
                </div>
            @elseif ($recommendations->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <h2 class="text-2xl font-bold text-slate-950">{{ __('recommendations.empty') }}</h2>
                    <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">{{ __('recommendations.empty_hint') }}</p>
                    <a href="{{ route('vacancies.index') }}"
                       class="mt-6 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        {{ __('recommendations.browse_catalog') }}
                    </a>
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($recommendations as $match)
                        @php($vacancy = $match->vacancy)
                        <article class="relative flex min-w-0 flex-col rounded-3xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-lg sm:p-6">
                            <div class="flex flex-col items-start gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <x-vacancy-company-avatar :vacancy="$vacancy" size="sm" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-500">{{ $vacancy->displayCompanyName() }}</p>
                                        @if ($vacancy->location)
                                            <p class="mt-0.5 truncate text-xs text-slate-400">{{ $vacancy->location }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <span class="match-score rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700"
                                          data-match-score="{{ $match->score }}">
                                        {{ __('recommendations.match_score', ['percent' => $match->score]) }}
                                    </span>
                                    <x-favorite-button :vacancy="$vacancy" :is-favorite="in_array($vacancy->id, $favoriteVacancyIds)" />
                                </div>
                            </div>

                            <h2 class="mt-4 break-words text-xl font-bold leading-snug text-slate-950">
                                <a href="{{ route('vacancies.show', $vacancy) }}" class="transition hover:text-blue-700">{{ $vacancy->title }}</a>
                            </h2>

                            @if ($vacancy->salary_from || $vacancy->salary_to)
                                <p class="mt-3 font-semibold text-slate-900">
                                    @if ($vacancy->salary_from && $vacancy->salary_to)
                                        {{ number_format($vacancy->salary_from, 0, '.', ' ') }} – {{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency }}
                                    @elseif ($vacancy->salary_from)
                                        {{ __('vacancies.salary_from', ['amount' => number_format($vacancy->salary_from, 0, '.', ' '), 'currency' => $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency]) }}
                                    @else
                                        {{ __('vacancies.salary_to', ['amount' => number_format($vacancy->salary_to, 0, '.', ' '), 'currency' => $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency]) }}
                                    @endif
                                </p>
                            @endif

                            <div class="mt-3">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">{{ __('recommendations.matched_skills') }}</p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($match->matchedSkills as $skill)
                                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">{{ $skill }}</span>
                                    @endforeach
                                </div>
                                @if (! empty($match->reasons))
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @foreach ($match->reasons as $reason)
                                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">{{ __('recommendations.reasons.' . $reason) }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('vacancies.show', $vacancy) }}"
                               class="mt-5 inline-flex items-center text-sm font-semibold text-blue-700 transition hover:text-blue-800">
                                {{ __('vacancies.view') }}
                                <svg class="ml-1.5 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                                </svg>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
