@extends('layouts.app')

@section('title', $vacancy->title . ' — JobFinder')
@section('meta_description', \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', strip_tags($vacancy->description ?: $vacancy->title . ' — ' . $vacancy->displayCompanyName())), 160))

@section('content')
    <div class="bg-slate-50">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
            @if (! $vacancy->is_active)
                <p class="mb-4 rounded-xl bg-amber-50 p-4 font-semibold text-amber-800">{{ __('release.closed') }}</p>
            @endif

            <nav class="flex items-center gap-2 text-sm text-slate-500" aria-label="{{ __('messages.breadcrumbs') }}">
                @if ($vacancy->isInternship())
                    <a href="{{ route('internships.index') }}" class="font-medium transition hover:text-blue-600">{{ __('vacancies.internships_nav') }}</a>
                @else
                    <a href="{{ route('vacancies.index') }}" class="font-medium transition hover:text-blue-600">{{ __('vacancies.nav') }}</a>
                @endif
                <svg class="h-4 w-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                </svg>
                <span class="truncate text-slate-400">{{ $vacancy->title }}</span>
            </nav>

            <section class="relative mt-5 overflow-hidden rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
                    <x-vacancy-company-avatar :vacancy="$vacancy" size="lg" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="break-words font-semibold text-blue-600">{{ $vacancy->displayCompanyName() }}</p>
                            @if ($vacancy->isInternship())
                                <span class="rounded-full bg-cyan-50 px-2.5 py-1 text-[11px] font-bold text-cyan-700">{{ __('vacancies.internship_badge') }}</span>
                            @endif
                            @if ($vacancy->isExternal())
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">{{ $vacancy->source->label() }}</span>
                            @endif
                        </div>
                        <h1 class="mt-2 max-w-4xl break-words text-2xl font-bold leading-tight tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                            {{ $vacancy->title }}
                        </h1>

                        <p class="mt-6 text-2xl font-bold text-slate-950 sm:text-3xl">
                            @if ($vacancy->salary_from && $vacancy->salary_to)
                                {{ number_format($vacancy->salary_from, 0, '.', ' ') }}–{{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency }}
                            @elseif ($vacancy->salary_from)
                                {{ __('vacancies.salary_from', ['amount' => number_format($vacancy->salary_from, 0, '.', ' '), 'currency' => $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency]) }}
                            @elseif ($vacancy->salary_to)
                                {{ __('vacancies.salary_to', ['amount' => number_format($vacancy->salary_to, 0, '.', ' '), 'currency' => $vacancy->currency === 'KZT' ? '₸' : $vacancy->currency]) }}
                            @else
                                <span class="text-xl font-semibold text-slate-500">{{ __('vacancies.salary_not_specified') }}</span>
                            @endif
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2 text-sm">
                            <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3.5 py-2 font-medium text-slate-700">
                                <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8.5A1.5 1.5 0 0 1 5.5 7h13A1.5 1.5 0 0 1 20 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-9ZM9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7"/>
                                </svg>
                                {{ __('enums.employment_types.' . $vacancy->employment_type->value) }}
                            </span>
                            @if ($vacancy->location)
                                <span class="inline-flex max-w-full items-center gap-2 rounded-full bg-blue-50 px-3.5 py-2 font-medium text-blue-700">
                                    <svg class="h-4 w-4 shrink-0 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                    <span class="break-words">{{ $vacancy->location }}</span>
                                </span>
                            @endif
                        </div>

                        @auth('api')
                            @if (auth('api')->user()->isApplicant())
                                <div class="mt-5 flex items-center gap-3">
                                    <x-favorite-button :vacancy="$vacancy" :is-favorite="$isFavorite" />
                                    <span class="text-sm font-medium text-slate-500">
                                        {{ $isFavorite ? __('favorites.remove') : __('favorites.save') }}
                                    </span>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </section>

            <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-9">
                    <div class="flex items-center gap-3">
                        <span class="h-7 w-1 rounded-full bg-blue-600"></span>
                        <h2 class="text-2xl font-bold text-slate-950">{{ $vacancy->isInternship() ? __('vacancies.about_internship') : __('vacancies.about') }}</h2>
                    </div>
                    <div class="mt-6 whitespace-pre-line break-words text-base leading-8 text-slate-600">{{ $vacancy->description ?: __('vacancies.no_description') }}</div>
                </article>

                <aside class="space-y-4 lg:sticky lg:top-6">
                    <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-lg shadow-slate-200/60">
                        @if ($vacancy->isExternal())
                            <a href="{{ $vacancy->external_url }}" target="_blank" rel="noopener noreferrer"
                               class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                                {{ __('vacancies.open_on_hh') }}
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 4h6v6m0-6-9 9M20 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h5"/>
                                </svg>
                            </a>
                            <p class="mt-3 text-center text-xs leading-5 text-slate-500">{{ __('vacancies.external_hint') }}</p>
                        @else
                            @guest('api')
                                <a href="{{ route('login') }}"
                                   class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                                    {{ __('applications.login_to_apply') }}
                                </a>
                            @else
                                @php
                                    $user = auth('api')->user();
                                @endphp
                                @if (! $vacancy->is_active)
                                    <p class="rounded-xl bg-amber-50 p-4 text-center font-semibold text-amber-800">{{ __('release.closed') }}</p>
                                @elseif ($user->isEmployer())
                                    @if ($vacancy->company?->user_id === $user->id)
                                        <a href="{{ route('employer.applications.index') }}"
                                           class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                                            {{ __('chat.employer_open') }}
                                        </a>
                                        <p class="mt-3 text-center text-xs leading-5 text-slate-500">{{ __('chat.employer_hint') }}</p>
                                    @else
                                        <div class="rounded-xl bg-slate-100 px-5 py-4 text-center text-sm font-semibold text-slate-600">
                                            {{ __('applications.employer_unavailable') }}
                                        </div>
                                    @endif
                                @elseif ($hasApplied)
                                    <button type="button" disabled aria-disabled="true"
                                            class="flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-emerald-600 px-5 py-3.5 font-semibold text-white">
                                        {{ __('applications.already_applied') }}
                                    </button>
                                    @if ($application)
                                        <a href="{{ route('conversations.start', $application) }}"
                                           class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-5 py-3.5 font-semibold text-blue-700 transition hover:border-blue-300 hover:bg-blue-100">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-7l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                                            </svg>
                                            {{ __('chat.with_employer') }}
                                        </a>
                                    @endif
                                @elseif ($userResume === null)
                                    <a href="{{ route('resumes.create') }}"
                                       class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                                        {{ __('applications.create_resume_to_apply') }}
                                    </a>
                                @else
                                    <button type="button" data-open-apply-modal
                                            class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                                        {{ __('applications.apply') }}
                                    </button>
                                    <p class="mt-3 text-center text-xs leading-5 text-slate-500">
                                        {{ __('applications.sent_with_resume', ['title' => $userResume->title]) }}
                                    </p>
                                    <p class="mt-2 text-center text-xs leading-5 text-slate-400">
                                        {{ __('chat.after_apply_hint') }}
                                    </p>
                                @endif
                            @endguest
                        @endif
                    </div>

                    @if ($vacancy->isInternship())
                        <div class="rounded-3xl border border-cyan-100 bg-white p-6 shadow-sm">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-cyan-700">{{ __('vacancies.internship_details') }}</p>
                            <dl class="mt-4 space-y-3 text-sm">
                                @if ($vacancy->duration_months)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.duration_months') }}</dt>
                                        <dd class="font-semibold text-slate-900">{{ $vacancy->duration_months }}</dd>
                                    </div>
                                @endif
                                @if ($vacancy->stipend)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.stipend') }}</dt>
                                        <dd class="font-semibold text-slate-900">{{ number_format($vacancy->stipend, 0, '.', ' ') }} ₸</dd>
                                    </div>
                                @endif
                                @if ($vacancy->application_deadline)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.application_deadline') }}</dt>
                                        <dd class="font-semibold text-slate-900">{{ $vacancy->application_deadline->format('d.m.Y') }}</dd>
                                    </div>
                                @endif
                                @if ($vacancy->required_study_year)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.required_study_year') }}</dt>
                                        <dd class="font-semibold text-slate-900">{{ $vacancy->required_study_year }}</dd>
                                    </div>
                                @endif
                                @if ($vacancy->required_study_program)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.required_study_program') }}</dt>
                                        <dd class="text-right font-semibold text-slate-900">{{ $vacancy->required_study_program }}</dd>
                                    </div>
                                @endif
                                @if ($vacancy->seats)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.seats') }}</dt>
                                        <dd class="font-semibold text-slate-900">{{ $vacancy->seats }}</dd>
                                    </div>
                                @endif
                                @if ($vacancy->is_remote)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.is_remote') }}</dt>
                                        <dd class="font-semibold text-emerald-700">{{ __('vacancies.remote') }}</dd>
                                    </div>
                                @endif
                                @if ($vacancy->language)
                                    <div class="flex items-center justify-between gap-4">
                                        <dt class="text-slate-500">{{ __('vacancies.language') }}</dt>
                                        <dd class="font-semibold text-slate-900">{{ $vacancy->language }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    @endif

                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">{{ __('companies.about') }}</p>
                        <div class="mt-4 flex items-center gap-3">
                            <x-vacancy-company-avatar :vacancy="$vacancy" size="sm" />
                            <div class="min-w-0">
                                @if ($vacancy->company)
                                    <h2 class="truncate font-bold text-slate-950"><a href="{{ route('companies.show', $vacancy->company) }}" class="hover:text-blue-600">{{ $vacancy->displayCompanyName() }}</a></h2>
                                    @if ($vacancy->company->location)
                                        <p class="mt-0.5 text-sm text-slate-500">{{ $vacancy->company->location }}</p>
                                    @endif
                                @else
                                    <h2 class="break-words font-bold text-slate-950">{{ $vacancy->displayCompanyName() }}</h2>
                                    <p class="mt-0.5 text-sm text-slate-500">{{ $vacancy->source->label() }}</p>
                                @endif
                            </div>
                        </div>
                        @if ($vacancy->company?->description)
                            <p class="mt-4 break-words text-sm leading-6 text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($vacancy->company->description), 140) }}
                            </p>
                        @endif
                        @if ($vacancy->isExternal() && $vacancy->external_url)
                            <a href="{{ $vacancy->external_url }}" target="_blank" rel="noopener noreferrer"
                               class="mt-4 inline-flex text-sm font-semibold text-blue-600 hover:text-blue-700">
                                {{ __('vacancies.open_on_hh') }} →
                            </a>
                        @endif
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-100/70 px-5 py-4 text-sm text-slate-500">
                        <div class="flex items-center justify-between gap-4">
                            <span>{{ __('vacancies.published_at') }}</span>
                            <time class="font-semibold text-slate-700" datetime="{{ $vacancy->created_at->toDateString() }}">
                                {{ $vacancy->created_at->format('d.m.Y') }}
                            </time>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-4 border-t border-slate-200 pt-3">
                            <span>{{ __('vacancies.number') }}</span>
                            <span class="font-semibold text-slate-700">#{{ $vacancy->id }}</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    @auth('api')
        @if (auth('api')->user()->isApplicant() && ! $hasApplied && $userResume)
            <div id="apply-modal" class="fixed inset-0 z-50 hidden items-start justify-center overflow-y-auto bg-slate-900/50 p-4 backdrop-blur-sm sm:items-center" role="dialog" aria-modal="true" aria-labelledby="apply-modal-title">
                <div class="my-auto max-h-[calc(100dvh-2rem)] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-5 shadow-2xl sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('applications.application_for') }}</p>
                            <h2 id="apply-modal-title" class="mt-2 break-words text-xl font-bold text-slate-950 sm:text-2xl">{{ $vacancy->title }}</h2>
                            <p class="mt-1 break-words text-sm text-slate-500">{{ $vacancy->displayCompanyName() }}</p>
                        </div>
                        <button type="button" data-close-apply-modal aria-label="{{ __('messages.close') }}"
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:text-slate-600 focus:outline-none focus:ring-4 focus:ring-blue-100">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                            </svg>
                        </button>
                    </div>

                    <div class="mt-5 break-words rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm sm:mt-6">
                        <p class="font-semibold text-slate-900">{{ __('resumes.label') }}: {{ $userResume->title }}</p>
                        <p class="mt-1 text-slate-500">
                            {{ collect([$userResume->city, $userResume->experience_years ? trans_choice('resumes.experience_count', $userResume->experience_years, ['count' => $userResume->experience_years]) : null, $userResume->expected_salary ? number_format($userResume->expected_salary, 0, '.', ' ') . ' ' . $userResume->currency : null])->filter()->join(' · ') }}
                        </p>
                        @if ($userResume->has_file)
                            <a href="{{ route('resumes.file.download', $userResume) }}"
                               class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-blue-700 transition hover:text-blue-800">
                                {{ __('resumes.file_download') }}
                            </a>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('applications.store', $vacancy) }}" class="mt-5 sm:mt-6">
                        @csrf

                        <label for="cover_letter" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('applications.cover_letter') }}</label>
                        <textarea id="cover_letter" name="cover_letter" rows="5" placeholder="{{ __('applications.cover_letter_placeholder') }}"
                                  class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('cover_letter') }}</textarea>
                        @error('cover_letter')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <button type="submit"
                                class="mt-5 w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                            {{ __('applications.submit') }}
                        </button>
                    </form>
                </div>
            </div>

        @endif
    @endauth
@endsection
