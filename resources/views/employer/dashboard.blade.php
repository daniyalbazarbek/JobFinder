@extends('layouts.app')

@section('title', __('dashboards.employer.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="relative overflow-hidden border-b border-slate-800 bg-slate-950 text-white">
            <div class="absolute inset-y-0 right-0 hidden w-1/3 opacity-20 lg:block"
                 style="background-image: linear-gradient(rgba(96, 165, 250, .28) 1px, transparent 1px), linear-gradient(90deg, rgba(96, 165, 250, .28) 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="absolute right-[12%] top-8 h-32 w-32 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-500 text-sm font-bold">A</span>
                            <p class="break-words text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">{{ $company?->name ?? __('employers.label_singular') }} · {{ __('employers.label_singular') }}</p>
                        </div>
                        <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-5xl">{{ __('dashboards.employer.heading') }}</h1>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                            {{ __('dashboards.employer.intro') }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('employer.applications.index') }}"
                           class="rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            {{ __('applications.label') }}
                            @if ($applicationsCount > 0)
                                · {{ $applicationsCount }}
                            @endif
                        </a>
                        <a href="{{ route('employer.vacancies.create') }}"
                           class="rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/40 transition hover:bg-blue-400">
                            {{ __('vacancies.publish_action') }}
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
                        'done' => $company !== null && $companyCompletion >= 100,
                        'label' => __('onboarding.company'),
                        'hint' => __('onboarding.company_hint'),
                        'url' => route('profile.edit').'#company',
                    ],
                    [
                        'done' => $vacancies->isNotEmpty(),
                        'label' => __('onboarding.first_vacancy'),
                        'hint' => __('onboarding.first_vacancy_hint'),
                        'url' => route('employer.vacancies.create'),
                    ],
                    [
                        'done' => $applicationsCount > 0,
                        'label' => __('onboarding.first_candidate'),
                        'hint' => __('onboarding.first_candidate_hint'),
                        'url' => route('employer.applications.index'),
                    ],
                ];
            @endphp
            @include('partials.onboarding', ['items' => $onboardingItems])

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ __('vacancies.active') }}</p>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $vacancies->where('is_active', true)->count() }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">{{ __('vacancies.published_by_company') }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ __('applications.all') }}</p>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-700">{{ trans_choice('applications.new_count', $pendingCount, ['count' => $pendingCount]) }}</span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $applicationsCount }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">{{ __('applications.for_all_vacancies') }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ __('enums.application_statuses.pending') }}</p>
                        <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $pendingCount }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">{{ __('applications.awaiting_decision') }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">{{ __('enums.application_statuses.accepted') }}</p>
                        <svg class="h-5 w-5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $acceptedCount }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">{{ __('applications.candidates_accepted') }}</p>
                </article>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
                <div class="space-y-6">
                    <article class="rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">{{ __('vacancies.publications') }}</p>
                                <h2 class="mt-1.5 text-xl font-bold text-slate-950">{{ __('vacancies.active') }}</h2>
                            </div>
                            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('vacancies.open_catalog') }}</a>
                        </div>

                        @if ($vacancies->isEmpty())
                            <div class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-900">{{ __('vacancies.none') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('vacancies.first_hint') }}</p>
                            </div>
                        @else
                            <div class="divide-y divide-slate-100">
                                @foreach ($vacancies as $vacancy)
                                    <div class="grid gap-4 px-4 py-5 sm:px-6 md:grid-cols-[minmax(0,1fr)_auto_auto] md:items-center">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="break-words font-bold text-slate-950">{{ $vacancy->title }}</h3>
                                                @if ($vacancy->is_active)
                                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">{{ __('vacancies.active_singular') }}</span>
                                                @else
                                                    <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">{{ __('vacancies.inactive') }}</span>
                                                @endif
                                            </div>
                                            <p class="mt-1 break-words text-sm text-slate-500">
                                                {{ collect([$vacancy->location, __('enums.employment_types.' . $vacancy->employment_type->value)])->filter()->join(' · ') }}
                                            </p>
                                        </div>
                                        <a href="{{ route('employer.applications.index') }}"
                                            class="flex gap-6 text-sm md:text-right md:hover:text-blue-700">
                                             <div><span class="block font-bold text-slate-900">{{ $vacancy->applications_count }}</span><span class="text-xs text-slate-400">{{ trans_choice('applications.count', $vacancy->applications_count, ['count' => $vacancy->applications_count]) }}</span></div>
                                        </a>
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('employer.vacancies.edit', $vacancy) }}" aria-label="{{ __('messages.edit') }}"
                                               class="flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-blue-300 hover:text-blue-700">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4.5-1 9.8-9.8a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z"/></svg>
                                            </a>
                                            <a href="{{ route('vacancies.show', $vacancy) }}" aria-label="{{ __('vacancies.view') }}"
                                               class="flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-blue-300 hover:text-blue-700">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                                            </a>
                                            <form method="POST" action="{{ route($vacancy->is_active ? 'employer.vacancies.archive' : 'employer.vacancies.activate', $vacancy) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold">{{ $vacancy->is_active ? __('release.archive') : __('release.activate') }}</button>
                                            </form>
                                            @if ($vacancy->applications_count === 0)
                                            <form method="POST" action="{{ route('employer.vacancies.destroy', $vacancy) }}"
                                                  onsubmit="return confirm({{ \Illuminate\Support\Js::from(__('vacancies.delete_confirm')) }})">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" aria-label="{{ __('vacancies.delete_action') }}"
                                                        class="flex h-11 w-11 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-red-300 hover:text-red-600">
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M10 11v6M14 11v6M6 7l1 12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1l1-12M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('applications.fresh') }}</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">{{ __('applications.new_candidates') }}</h2>
                            </div>
                            <a href="{{ route('employer.applications.index') }}"
                               class="w-fit rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-200">{{ __('applications.all') }}</a>
                        </div>

                        @if ($recentApplications->isEmpty())
                            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
                                <p class="font-semibold text-slate-900">{{ __('applications.no_candidates') }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ __('applications.new_here') }}</p>
                            </div>
                        @else
                            <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                                @foreach ($recentApplications as $application)
                                    <div class="rounded-2xl border border-slate-200 p-5">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                                                {{ mb_strtoupper(mb_substr($application->user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <h3 class="break-words font-bold text-slate-950">{{ $application->user->name }}</h3>
                                                <p class="break-words text-xs text-slate-500">{{ $application->vacancy->title }}</p>
                                            </div>
                                        </div>
                                        <p class="mt-4 break-words text-sm leading-6 text-slate-600">
                                            {{ $application->resume?->skills ? implode(', ', array_slice($application->resume->skills, 0, 3)) : __('resumes.no_skills') }}
                                        </p>
                                        <x-application-status :status="$application->status" class="mt-4" />
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                </div>

                <aside class="space-y-6">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 text-xl font-bold text-white">
                                {{ $company ? mb_strtoupper(mb_substr($company->name, 0, 1)) : 'A' }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="break-words font-bold text-slate-950">{{ $company?->name ?? __('companies.yours') }}</h2>
                                <p class="mt-0.5 break-words text-sm text-slate-500">{{ $company?->location ?? __('companies.profile_incomplete') }}</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <div class="flex items-center justify-between text-sm"><span class="font-medium text-slate-700">{{ __('companies.profile') }}</span><span class="font-bold text-blue-600">{{ $companyCompletion }}%</span></div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-blue-600" style="width: {{ $companyCompletion }}%"></div></div>
                            <p class="mt-3 text-sm leading-6 text-slate-500">{{ __('companies.profile_hint') }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}#company" class="mt-5 block rounded-xl border border-slate-200 py-2.5 text-center text-sm font-semibold text-blue-600">{{ __('messages.edit') }}</a>
                        @if ($company)
                            <a href="{{ route('companies.show', $company) }}" class="mt-3 block text-center text-sm font-semibold text-blue-600">{{ __('release.public_company') }}</a>
                        @endif
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-slate-950">{{ __('dashboards.employer.funnel') }}</h2>
                            <span class="text-xs font-medium text-slate-400">{{ trans_choice('messages.day_count', 30, ['count' => 30]) }}</span>
                        </div>
                        <div class="mt-6 space-y-5">
                            @php
                                $funnelMax = max($pendingCount, $reviewedCount, $acceptedCount, $rejectedCount, 1);
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">{{ __('applications.new') }}</span><strong class="text-slate-900">{{ $pendingCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-blue-500" style="width: {{ round($pendingCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">{{ __('enums.application_statuses.reviewed') }}</span><strong class="text-slate-900">{{ $reviewedCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-cyan-500" style="width: {{ round($reviewedCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">{{ __('enums.application_statuses.accepted') }}</span><strong class="text-slate-900">{{ $acceptedCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-emerald-500" style="width: {{ round($acceptedCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">{{ __('enums.application_statuses.rejected') }}</span><strong class="text-slate-900">{{ $rejectedCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-red-400" style="width: {{ round($rejectedCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-3xl bg-slate-900 p-6 text-white shadow-lg">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-300">{{ __('dashboards.employer.quick_start') }}</p>
                        <h2 class="mt-3 text-xl font-bold">{{ __('dashboards.employer.find_employee') }}</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-300">{{ __('dashboards.employer.quick_start_hint') }}</p>
                        <a href="{{ route('employer.vacancies.create') }}" class="mt-5 block w-full rounded-xl bg-white py-3 text-center text-sm font-semibold text-slate-950 transition hover:bg-blue-50">{{ __('vacancies.publish_action') }}</a>
                    </article>
                </aside>
            </div>
        </section>
    </div>
@endsection
