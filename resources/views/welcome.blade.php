@extends('layouts.app')

@section('title', __('messages.home_title'))

@section('content')
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:py-24">
            <div class="max-w-3xl">
                <p class="mb-4 text-sm font-semibold uppercase tracking-wide text-blue-100">
                    {{ __('messages.hero.eyebrow') }}
                </p>
                <h1 class="text-3xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                    {{ __('messages.hero.title') }}
                </h1>
                <p class="mt-6 text-lg text-blue-100">
                    {{ __('messages.hero.description') }}
                </p>
            </div>

            <form method="GET" action="{{ route('vacancies.index') }}" class="mt-10 grid gap-4 rounded-2xl bg-white p-4 shadow-xl md:grid-cols-[1fr_220px_auto]">
                <input
                    type="text"
                    name="q"
                    placeholder="{{ __('vacancies.search_placeholder') }}"
                    aria-label="{{ __('vacancies.search_placeholder') }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <input
                    type="text"
                    name="location"
                    placeholder="{{ __('messages.city') }}"
                    aria-label="{{ __('messages.city') }}"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                    {{ __('messages.search') }}
                </button>
            </form>
        </div>
    </section>

    <section id="vacancies" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">{{ __('vacancies.nav') }}</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ __('vacancies.popular') }}</h2>
            </div>
            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('messages.view_all') }}</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-xl font-bold text-slate-900">{{ __('vacancies.demo.frontend_title') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('vacancies.demo.frontend_company') }}</p>
                    </div>
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">{{ __('vacancies.demo.remote') }}</span>
                </div>
                <p class="mt-5 text-2xl font-bold text-slate-900">{{ __('vacancies.salary_from', ['amount' => '450 000', 'currency' => '₸']) }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ __('vacancies.demo.frontend_skills') }}</p>
                <button class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">{{ __('applications.apply') }}</button>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-xl font-bold text-slate-900">{{ __('vacancies.demo.backend_title') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('vacancies.demo.backend_company') }}</p>
                    </div>
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">{{ __('vacancies.demo.office') }}</span>
                </div>
                <p class="mt-5 text-2xl font-bold text-slate-900">{{ __('vacancies.salary_from', ['amount' => '550 000', 'currency' => '₸']) }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ __('vacancies.demo.backend_skills') }}</p>
                <button class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">{{ __('applications.apply') }}</button>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-xl font-bold text-slate-900">{{ __('vacancies.demo.hr_title') }}</h3>
                        <p class="mt-1 text-sm text-slate-500">{{ __('vacancies.demo.hr_company') }}</p>
                    </div>
                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">{{ __('vacancies.demo.hybrid') }}</span>
                </div>
                <p class="mt-5 text-2xl font-bold text-slate-900">{{ __('vacancies.salary_from', ['amount' => '300 000', 'currency' => '₸']) }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ __('vacancies.demo.hr_skills') }}</p>
                <button class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">{{ __('applications.apply') }}</button>
            </article>
        </div>
    </section>

    <section id="companies" class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-12 sm:px-6 sm:py-14 md:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">1 200+</p>
                <p class="mt-2 text-slate-600">{{ __('vacancies.active_count_label') }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">350+</p>
                <p class="mt-2 text-slate-600">{{ __('companies.platform_count') }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">8 000+</p>
                <p class="mt-2 text-slate-600">{{ __('users.monthly_applicants') }}</p>
            </div>
        </div>
    </section>

    <section id="resume" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14">
        <div class="rounded-3xl bg-slate-900 px-6 py-10 text-white md:px-10">
            <h2 class="text-3xl font-bold">{{ __('resumes.cta_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-300">
                {{ __('resumes.cta_description') }}
            </p>
            <a href="#" class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 font-semibold text-slate-900 hover:bg-slate-100">
                {{ __('resumes.create_action') }}
            </a>
        </div>
    </section>
@endsection
