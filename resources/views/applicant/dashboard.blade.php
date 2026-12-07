@extends('layouts.app')

@section('title', __('dashboards.applicant.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-3">
                            <span class="h-px w-8 bg-blue-400"></span>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">{{ __('dashboards.applicant.label') }}</p>
                        </div>
                        <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-5xl">{{ __('dashboards.applicant.heading') }}</h1>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                            {{ __('dashboards.applicant.intro') }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('vacancies.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            {{ __('vacancies.find') }}
                        </a>
                        <a href="{{ route('resumes.create') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-400">
                            {{ __('resumes.create_action') }}
                            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
            @php
                $onboardingItems = [
                    [
                        'done' => auth('api')->user()->hasVerifiedEmail(),
                        'label' => __('onboarding.verify_email'),
                        'hint' => __('onboarding.verify_email_hint'),
                        'url' => route('verification.notice'),
                    ],
                    [
                        'done' => $resume !== null,
                        'label' => __('onboarding.resume'),
                        'hint' => __('onboarding.resume_hint'),
                        'url' => $resume ? route('resumes.edit', $resume) : route('resumes.create'),
                    ],
                    [
                        'done' => $applications->isNotEmpty(),
                        'label' => __('onboarding.first_application'),
                        'hint' => __('onboarding.first_application_hint'),
                        'url' => route('vacancies.index'),
                    ],
                ];
            @endphp
            @include('partials.onboarding', ['items' => $onboardingItems])

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('applications.mine') }}</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $applications->count() }}</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8.5A1.5 1.5 0 0 1 5.5 7h13A1.5 1.5 0 0 1 20 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-9ZM9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-slate-400">{{ __('applications.total_sent') }}</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('enums.application_statuses.pending') }}</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $pendingCount }}</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-slate-400">{{ __('applications.awaiting_response') }}</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">{{ __('enums.application_statuses.accepted') }}</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $acceptedCount }}</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-emerald-600">{{ trans_choice('applications.invitation_count', $acceptedCount, ['count' => $acceptedCount]) }}</p>
                </article>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div class="min-w-0 space-y-6">
                    <article id="resumes" class="scroll-mt-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('resumes.primary') }}</p>
                                @if ($resume)
                                    <h2 class="mt-2 break-words text-2xl font-bold tracking-tight text-slate-950">{{ $resume->title }}</h2>
                                    <p class="mt-1 break-words text-sm text-slate-500">
                                        {{ collect([$resume->city, $resume->experience_years ? trans_choice('resumes.experience_count', $resume->experience_years, ['count' => $resume->experience_years]) : null, $resume->expected_salary ? number_format($resume->expected_salary, 0, '.', ' ') . ' ' . $resume->currency : null])->filter()->join(' · ') }}
                                    </p>
                                @else
                                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950">{{ __('resumes.none') }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">{{ __('resumes.none_hint') }}</p>
                                @endif
                            </div>
                            @if ($resume)
                                <span class="w-fit rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">{{ __('messages.published') }}</span>
                            @endif
                        </div>
                        <div class="grid gap-6 p-6 sm:grid-cols-[1fr_auto] sm:items-end">
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">{{ __('resumes.profile_completion') }}</span>
                                    <span class="font-bold text-blue-600">{{ $completion }}%</span>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-cyan-400" style="width: {{ min(100, max(0, (int) $completion)) }}%"></div>
                                </div>
                                <p class="mt-3 text-sm leading-6 text-slate-500">{{ __('resumes.completion_hint') }}</p>
                            </div>
                            @if ($resume)
                                <div class="flex flex-wrap gap-3">
                                    @if ($resume->has_file)
                                        <a href="{{ route('resumes.file.download', $resume) }}"
                                           class="inline-flex items-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">
                                            {{ __('resumes.file_download') }}
                                        </a>
                                    @endif
                                    <a href="{{ route('resumes.edit', $resume) }}"
                                       class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">
                                        {{ __('messages.edit') }}
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('resumes.create') }}"
                                   class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                    {{ __('resumes.create_action') }}
                                </a>
                            @endif
                        </div>
                    </article>

                    <article id="applications" class="scroll-mt-6 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('dashboards.applicant.current_search') }}</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">{{ __('applications.recent') }}</h2>
                            </div>
                            <a href="{{ route('vacancies.index') }}" class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-200">{{ __('vacancies.find') }}</a>
                        </div>

                        @if ($applications->isEmpty())
                            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
                                <p class="font-semibold text-slate-900">{{ __('applications.none') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('applications.none_applicant_hint') }}</p>
                            </div>
                        @else
                            <div class="mt-6 divide-y divide-slate-100">
                                @foreach ($applications as $application)
                                    <div class="flex flex-col gap-3 py-4 first:pt-0 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <x-company-avatar :company="$application->vacancy->company" size="sm" />
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    @if ($application->vacancy->trashed())
                                                        <span class="block truncate font-semibold text-slate-900">{{ $application->vacancy->title }}</span>
                                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">{{ __('vacancies.deleted_badge') }}</span>
                                                    @else
                                                        @if (! $application->vacancy->is_active)
                                                            <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs text-amber-700">{{ __('release.closed') }}</span>
                                                        @endif
                                                        <a href="{{ route('vacancies.show', $application->vacancy) }}"
                                                           class="block truncate font-semibold text-slate-900 transition hover:text-blue-700">
                                                            {{ $application->vacancy->title }}
                                                        </a>
                                                    @endif
                                                </div>
                                                <p class="mt-0.5 break-words text-sm text-slate-500">
                                                    {{ $application->vacancy->company->name }} · {{ $application->created_at->format('d.m.Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-2 sm:flex-col sm:items-end">
                                            <x-application-status :status="$application->status" />

                                            @php($conversation = ($conversations ?? collect())->get($application->id))
                                            <a href="{{ route('conversations.start', $application) }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-blue-300 hover:text-blue-700">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-7l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                                                </svg>
                                                {{ __('chat.open') }}
                                                @if (($conversation->unread_count ?? 0) > 0)
                                                    <span class="rounded-full bg-blue-600 px-1.5 py-0.5 text-[10px] font-bold text-white">
                                                        {{ $conversation->unread_count > 9 ? '9+' : $conversation->unread_count }}
                                                    </span>
                                                @endif
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('vacancies.for_you') }}</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">{{ __('vacancies.recommended') }}</h2>
                            </div>
                            <a href="{{ route('vacancies.recommended') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('messages.view_all') }}</a>
                        </div>
                        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                            @if ($resume === null)
                                <div class="md:col-span-2 rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
                                    <p class="font-semibold text-slate-900">{{ __('recommendations.no_resume') }}</p>
                                    <a href="{{ route('resumes.create') }}" class="mt-4 inline-flex rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                        {{ __('recommendations.create_resume') }}
                                    </a>
                                </div>
                            @elseif (empty($resume->skills))
                                <div class="md:col-span-2 rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
                                    <p class="font-semibold text-slate-900">{{ __('recommendations.no_skills') }}</p>
                                    <a href="{{ route('resumes.edit', $resume) }}" class="mt-4 inline-flex rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                        {{ __('recommendations.add_skills') }}
                                    </a>
                                </div>
                            @else
                                @forelse ($recommendations as $match)
                                    @php($vacancy = $match->vacancy)
                                    <article class="relative min-w-0 rounded-2xl border border-slate-200 p-5 transition hover:border-blue-300 hover:shadow-md">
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
                                                <span data-match-score="{{ $match->score }}"
                                                      class="match-score rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">
                                                    {{ __('recommendations.match_score', ['percent' => $match->score]) }}
                                                </span>
                                                <x-favorite-button :vacancy="$vacancy" :is-favorite="in_array($vacancy->id, $favoriteVacancyIds)" />
                                            </div>
                                        </div>
                                        <h3 class="mt-4 break-words font-bold text-slate-950">
                                            <a href="{{ route('vacancies.show', $vacancy) }}" class="transition hover:text-blue-700">{{ $vacancy->title }}</a>
                                        </h3>
                                        @if ($vacancy->salary_from || $vacancy->salary_to)
                                            <p class="mt-3 font-semibold text-slate-900">
                                                @if ($vacancy->salary_from && $vacancy->salary_to)
                                                    {{ number_format($vacancy->salary_from, 0, '.', ' ') }} – {{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency }}
                                                @elseif ($vacancy->salary_from)
                                                    {{ __('vacancies.salary_from', ['amount' => number_format($vacancy->salary_from, 0, '.', ' '), 'currency' => $vacancy->currency]) }}
                                                @else
                                                    {{ __('vacancies.salary_to', ['amount' => number_format($vacancy->salary_to, 0, '.', ' '), 'currency' => $vacancy->currency]) }}
                                                @endif
                                            </p>
                                        @endif
                                        <div class="mt-3 flex flex-wrap gap-1.5">
                                            @foreach ($match->matchedSkills as $skill)
                                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">{{ $skill }}</span>
                                            @endforeach
                                        </div>
                                        @if (! empty($match->reasons))
                                            <div class="mt-2 flex flex-wrap gap-1.5">
                                                @foreach ($match->reasons as $reason)
                                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">{{ __('recommendations.reasons.' . $reason) }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </article>
                                @empty
                                    <div class="md:col-span-2 rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
                                        <p class="font-semibold text-slate-900">{{ __('recommendations.empty') }}</p>
                                        <p class="mt-1 text-sm text-slate-500">{{ __('recommendations.empty_hint') }}</p>
                                        <a href="{{ route('resumes.edit', $resume) }}" class="mt-4 inline-flex rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                            {{ __('recommendations.add_skills') }}
                                        </a>
                                    </div>
                                @endforelse
                            @endif
                        </div>
                    </article>
                </div>

                <aside class="space-y-6">
                    <article class="overflow-hidden rounded-3xl bg-blue-600 p-6 text-white shadow-lg shadow-blue-600/15">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 12h18"/>
                            </svg>
                        </span>
                        <h2 class="mt-5 text-xl font-bold">{{ __('resumes.improve_chances') }}</h2>
                        <p class="mt-2 text-sm leading-6 text-blue-100">{{ __('resumes.improve_chances_hint') }}</p>
                        <a href="{{ route('resumes.create') }}" class="mt-5 inline-flex items-center text-sm font-semibold text-white">
                            {{ __('resumes.add_action') }}
                            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </article>
                </aside>
            </div>
        </section>
    </div>
@endsection
