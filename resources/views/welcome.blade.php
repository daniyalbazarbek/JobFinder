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

    @if ($homeInternships->isNotEmpty())
        <section id="internships" class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-700">{{ __('vacancies.internships_tab') }}</p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ __('vacancies.internships_nav') }}</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">{{ __('vacancies.internships_intro') }}</p>
                    </div>
                    <a href="{{ route('internships.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('messages.view_all') }}</a>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($homeInternships as $vacancy)
                        <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex items-start gap-3">
                                <x-vacancy-company-avatar :vacancy="$vacancy" size="sm" />
                                <div class="min-w-0">
                                    <h3 class="break-words text-lg font-bold text-slate-900">
                                        <a href="{{ route('vacancies.show', $vacancy) }}" class="hover:text-blue-600">{{ $vacancy->title }}</a>
                                    </h3>
                                    <p class="mt-0.5 text-sm text-slate-500">{{ $vacancy->displayCompanyName() }}</p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2 text-xs font-medium text-slate-600">
                                @if ($vacancy->location)
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1">{{ $vacancy->location }}</span>
                                @endif
                                @if ($vacancy->duration_months)
                                    <span class="rounded-full bg-cyan-50 px-2.5 py-1 text-cyan-700">{{ $vacancy->duration_months }} {{ trans_choice('vacancies.months_count', $vacancy->duration_months, ['count' => $vacancy->duration_months]) }}</span>
                                @endif
                                @if ($vacancy->application_deadline)
                                    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-700">{{ __('vacancies.deadline_until', ['date' => $vacancy->application_deadline->format('d.m.Y')]) }}</span>
                                @endif
                            </div>

                            <p class="mt-4 line-clamp-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($vacancy->description), 160) }}</p>

                            <a href="{{ route('vacancies.show', $vacancy) }}" class="mt-auto pt-5 text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('vacancies.view') }} →</a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="vacancies" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">{{ __('vacancies.nav') }}</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">{{ __('release.latest') }}</h2>
            </div>
            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('messages.view_all') }}</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($homeVacancies as $vacancy)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-xl font-bold text-slate-900"><a href="{{ route('vacancies.show', $vacancy) }}">{{ $vacancy->title }}</a></h3>
                        <p class="mt-1 text-sm text-slate-500">{{ $vacancy->displayCompanyName() }}</p>
                    </div>
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">{{ $vacancy->location }}</span>
                </div>
                <p class="mt-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($vacancy->description, 140) }}</p>
                <a href="{{ route('vacancies.show', $vacancy) }}" class="mt-6 block rounded-xl bg-blue-600 px-4 py-3 text-center font-semibold text-white hover:bg-blue-700">{{ __('vacancies.view') }}</a>
            </article>
            @empty
                <p>{{ __('vacancies.none_active') }}</p>
            @endforelse
        </div>
    </section>

    <section id="companies" class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-12 sm:px-6 sm:py-14 md:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">{{ number_format($platformStats['vacancies'], 0, '.', ' ') }}</p>
                <p class="mt-2 text-slate-600">{{ __('vacancies.active_count_label') }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">{{ number_format($platformStats['companies'], 0, '.', ' ') }}</p>
                <p class="mt-2 text-slate-600">{{ __('companies.platform_count') }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">{{ number_format($platformStats['applicants'], 0, '.', ' ') }}</p>
                <p class="mt-2 text-slate-600">{{ __('release.applicants_count') }}</p>
            </div>
        </div>
    </section>

    <section id="resume" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-14">
        <div class="rounded-3xl bg-slate-900 px-6 py-10 text-white md:px-10">
            <h2 class="text-3xl font-bold">{{ __('resumes.cta_title') }}</h2>
            <p class="mt-3 max-w-2xl text-slate-300">
                {{ __('resumes.cta_description') }}
            </p>
            <a href="{{ route('resumes.create') }}" class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 font-semibold text-slate-900 hover:bg-slate-100">
                {{ __('resumes.create_action') }}
            </a>
        </div>
    </section>
@endsection
