@extends('layouts.app')

@section('title', $vacancy->title . ' — JobFinder')

@section('content')
    <div class="min-h-[calc(100vh-153px)] bg-slate-50">
        <div class="mx-auto max-w-6xl px-6 py-6 sm:py-8">
            @if (session('status'))
                <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <nav class="flex items-center gap-2 text-sm text-slate-500" aria-label="{{ __('messages.breadcrumbs') }}">
                <a href="{{ route('vacancies.index') }}" class="font-medium transition hover:text-blue-600">{{ __('vacancies.nav') }}</a>
                <svg class="h-4 w-4 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                </svg>
                <span class="truncate text-slate-400">{{ $vacancy->title }}</span>
            </nav>

            <section class="relative mt-5 overflow-hidden rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
                    <x-company-avatar :company="$vacancy->company" size="lg" />
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-blue-600">{{ $vacancy->company->name }}</p>
                        <h1 class="mt-2 max-w-4xl text-3xl font-bold leading-tight tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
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
                                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-3.5 py-2 font-medium text-blue-700">
                                    <svg class="h-4 w-4 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 5-8 10-8 10S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                        <circle cx="12" cy="10" r="2.5"/>
                                    </svg>
                                    {{ $vacancy->location }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-9">
                    <div class="flex items-center gap-3">
                        <span class="h-7 w-1 rounded-full bg-blue-600"></span>
                        <h2 class="text-2xl font-bold text-slate-950">{{ __('vacancies.about') }}</h2>
                    </div>
                    <div class="mt-6 whitespace-pre-line text-base leading-8 text-slate-600">{{ $vacancy->description ?: __('vacancies.no_description') }}</div>
                </article>

                <aside class="space-y-4 lg:sticky lg:top-6">
                    <div class="rounded-3xl border border-blue-100 bg-white p-6 shadow-lg shadow-slate-200/60">
                        @guest('api')
                            <a href="{{ route('login') }}"
                               class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                                {{ __('applications.login_to_apply') }}
                            </a>
                        @else
                            @php
                                $user = auth('api')->user();
                            @endphp
                            @if ($user->isEmployer())
                                <div class="rounded-xl bg-slate-100 px-5 py-4 text-center text-sm font-semibold text-slate-600">
                                    {{ __('applications.employer_unavailable') }}
                                </div>
                            @elseif ($hasApplied)
                                <button type="button" disabled aria-disabled="true"
                                        class="flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-emerald-600 px-5 py-3.5 font-semibold text-white">
                                    {{ __('applications.already_applied') }}
                                </button>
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
                            @endif
                        @endguest
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">{{ __('companies.about') }}</p>
                        <div class="mt-4 flex items-center gap-3">
                            <x-company-avatar :company="$vacancy->company" size="sm" />
                            <div class="min-w-0">
                                <h2 class="truncate font-bold text-slate-950">{{ $vacancy->company->name }}</h2>
                                @if ($vacancy->company->location)
                                    <p class="mt-0.5 text-sm text-slate-500">{{ $vacancy->company->location }}</p>
                                @endif
                            </div>
                        </div>
                        @if ($vacancy->company->description)
                            <p class="mt-4 text-sm leading-6 text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($vacancy->company->description), 140) }}
                            </p>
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
            <div id="apply-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="apply-modal-title">
                <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('applications.application_for') }}</p>
                            <h2 id="apply-modal-title" class="mt-2 text-2xl font-bold text-slate-950">{{ $vacancy->title }}</h2>
                            <p class="mt-1 text-sm text-slate-500">{{ $vacancy->company->name }}</p>
                        </div>
                        <button type="button" data-close-apply-modal aria-label="{{ __('messages.close') }}"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:text-slate-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                            </svg>
                        </button>
                    </div>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm">
                        <p class="font-semibold text-slate-900">{{ __('resumes.label') }}: {{ $userResume->title }}</p>
                        <p class="mt-1 text-slate-500">
                            {{ collect([$userResume->city, $userResume->experience_years ? trans_choice('resumes.experience_count', $userResume->experience_years, ['count' => $userResume->experience_years]) : null, $userResume->expected_salary ? number_format($userResume->expected_salary, 0, '.', ' ') . ' ' . $userResume->currency : null])->filter()->join(' · ') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('applications.store', $vacancy) }}" class="mt-6">
                        @csrf

                        <label for="cover_letter" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('applications.cover_letter') }}</label>
                        <textarea id="cover_letter" name="cover_letter" rows="5" placeholder="{{ __('applications.cover_letter_placeholder') }}"
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('cover_letter') }}</textarea>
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

            <script>
                (function () {
                    const modal = document.getElementById('apply-modal');
                    const openBtn = document.querySelector('[data-open-apply-modal]');
                    const closeBtn = document.querySelector('[data-close-apply-modal]');

                    if (!modal || !openBtn) {
                        return;
                    }

                    openBtn.addEventListener('click', () => {
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    });

                    closeBtn.addEventListener('click', () => {
                        modal.classList.add('hidden');
                        modal.classList.remove('flex');
                    });

                    modal.addEventListener('click', (event) => {
                        if (event.target === modal) {
                            modal.classList.add('hidden');
                            modal.classList.remove('flex');
                        }
                    });
                })();
            </script>
        @endif
    @endauth
@endsection
