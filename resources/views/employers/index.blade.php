@extends('layouts.app')

@section('title', __('employers.page_title'))

@section('content')
    <section class="relative overflow-hidden bg-slate-900 text-white">
        <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-blue-600/30 blur-3xl"></div>
        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[1fr_420px] lg:py-24">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-300">{{ __('employers.for_employers') }}</p>
                <h1 class="mt-4 max-w-3xl text-3xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                    {{ __('employers.hero_title') }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                    {{ __('employers.hero_description') }}
                </p>
                <a href="{{ route('register') }}"
                   class="mt-8 inline-flex rounded-xl bg-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-500">
                     {{ __('employers.create_account') }}
                </a>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur sm:p-8">
                <p class="text-sm font-semibold text-blue-300">{{ __('employers.coming_soon') }}</p>
                <ul class="mt-5 space-y-4 text-slate-200">
                    <li class="flex gap-3"><span class="text-blue-400">01</span> {{ __('employers.features.vacancies') }}</li>
                    <li class="flex gap-3"><span class="text-blue-400">02</span> {{ __('employers.features.resumes') }}</li>
                    <li class="flex gap-3"><span class="text-blue-400">03</span> {{ __('employers.features.applications') }}</li>
                    <li class="flex gap-3"><span class="text-blue-400">04</span> {{ __('employers.features.company') }}</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-20">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('employers.how_it_works') }}</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ __('employers.steps_title') }}</h2>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">1</span>
                <h3 class="mt-5 text-xl font-bold text-slate-900">{{ __('employers.steps.company_title') }}</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('employers.steps.company_text') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">2</span>
                <h3 class="mt-5 text-xl font-bold text-slate-900">{{ __('employers.steps.vacancy_title') }}</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('employers.steps.vacancy_text') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">3</span>
                <h3 class="mt-5 text-xl font-bold text-slate-900">{{ __('employers.steps.applications_title') }}</h3>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ __('employers.steps.applications_text') }}</p>
            </article>
        </div>
    </section>
@endsection
