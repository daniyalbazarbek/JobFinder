@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('title', $isInternshipCatalog ? __('vacancies.internships_page_title') : __('vacancies.page_title'))

@section('content')
    <div class="bg-slate-50">
        <section class="relative overflow-hidden border-b border-slate-200 bg-white">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-blue-600 via-indigo-500 to-cyan-400"></div>
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-600">{{ $isInternshipCatalog ? __('vacancies.internships_catalog') : __('vacancies.catalog') }}</p>
                        <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-5xl">{{ $isInternshipCatalog ? __('vacancies.internships_heading') : __('vacancies.heading') }}</h1>
                        <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                            {{ $isInternshipCatalog ? __('vacancies.internships_intro') : __('vacancies.intro') }}
                        </p>
                    </div>
                    <div class="max-w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 sm:w-fit">
                        <span class="block text-2xl font-bold text-slate-950">{{ $vacancies->total() }}</span>
                        <span class="text-sm text-slate-500">
                            {{ $isInternshipCatalog
                                ? trans_choice('vacancies.internships_active_count', $vacancies->total(), ['count' => $vacancies->total()])
                                : trans_choice('vacancies.active_count', $vacancies->total(), ['count' => $vacancies->total()]) }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
            @php
                $hasFilters = collect($filters)->except('opportunity_type')->contains(fn ($value) => filled($value));
                $activeFilterCount = collect($filters)->except('opportunity_type')->filter(fn ($value) => filled($value))->count();
                $opportunityType = $filters['opportunity_type'] ?? '';
                $tabBase = array_filter(request()->except(['opportunity_type', 'page']), fn ($value) => filled($value));
                $tabUrl = fn (string $type) => $type === 'internship'
                    ? route('internships.index', $tabBase)
                    : route('vacancies.index', $type === 'job' ? array_merge($tabBase, ['opportunity_type' => 'job']) : $tabBase);
                $filterUrl = fn (array $except) => route('vacancies.index', array_filter(
                    array_merge(request()->except(array_merge($except, ['opportunity_type'])), ['opportunity_type' => $opportunityType]),
                    fn ($value) => filled($value),
                ));

                $salaryChip = null;

                if (filled($filters['salary_min']) || filled($filters['salary_max'])) {
                    $salaryFrom = filled($filters['salary_min']) ? number_format((int) $filters['salary_min'], 0, '.', ' ') : null;
                    $salaryTo = filled($filters['salary_max']) ? number_format((int) $filters['salary_max'], 0, '.', ' ') : null;

                    $salaryChip = match (true) {
                        $salaryFrom !== null && $salaryTo !== null => "{$salaryFrom} – {$salaryTo} ₸",
                        $salaryFrom !== null => __('vacancies.salary_from', ['amount' => $salaryFrom, 'currency' => '₸']),
                        default => __('vacancies.salary_to', ['amount' => $salaryTo, 'currency' => '₸']),
                    };
                }
            @endphp

            <div class="mb-6 flex flex-wrap items-center gap-1.5 rounded-2xl border border-slate-200 bg-white p-1.5 shadow-sm">
                <a href="{{ $tabUrl('') }}"
                   @if ($opportunityType === '') aria-current="page" @endif
                   class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $opportunityType === '' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    {{ __('vacancies.all_opportunities') }}
                </a>
                <a href="{{ $tabUrl('job') }}"
                   @if ($opportunityType === 'job') aria-current="page" @endif
                   class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $opportunityType === 'job' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    {{ __('vacancies.jobs_tab') }}
                </a>
                <a href="{{ $tabUrl('internship') }}"
                   @if ($opportunityType === 'internship') aria-current="page" @endif
                   class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $opportunityType === 'internship' ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    {{ __('vacancies.internships_tab') }}
                </a>
            </div>

            <div class="grid gap-6 lg:grid-cols-[300px_minmax(0,1fr)] lg:items-start">
                <div class="flex items-center justify-between gap-3 lg:hidden">
                    <p class="text-sm font-semibold text-slate-600">{{ __('vacancies.found', ['count' => $vacancies->total()]) }}</p>
                    <button type="button" data-filters-toggle aria-expanded="false" aria-controls="vacancy-filters"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-blue-300 hover:text-blue-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        {{ __('vacancies.filters_title') }}
                        @if ($activeFilterCount > 0)
                            <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[11px] font-bold text-white">{{ $activeFilterCount }}</span>
                        @endif
                    </button>
                </div>

                <div data-filters-backdrop class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

                <aside id="vacancy-filters" data-filters-panel
                       class="fixed inset-y-0 right-0 z-50 hidden w-full max-w-sm overflow-y-auto bg-white p-4 shadow-2xl sm:p-5 lg:sticky lg:top-6 lg:z-auto lg:block lg:max-h-[calc(100dvh-3rem)] lg:w-auto lg:max-w-none lg:overflow-y-auto lg:bg-transparent lg:p-0 lg:shadow-none">
                    <form method="GET" action="{{ route('vacancies.index') }}"
                          class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        @if ($opportunityType !== '')
                            <input type="hidden" name="opportunity_type" value="{{ $opportunityType }}">
                        @endif
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-lg font-bold text-slate-950">{{ __('vacancies.filters_title') }}</h2>
                            <button type="button" data-filters-close aria-label="{{ __('vacancies.filters_close') }}"
                                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:text-slate-600 lg:hidden">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
                                </svg>
                            </button>
                        </div>

                        <div class="mt-5 space-y-5">
                            <div>
                                <label for="filter-q" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('vacancies.search_label') }}</label>
                                <input id="filter-q" type="search" name="q" value="{{ $filters['q'] }}"
                                       placeholder="{{ __('vacancies.search_placeholder_short') }}"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                            </div>

                            <div>
                                <label for="filter-location" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('messages.city') }}</label>
                                <input id="filter-location" type="search" name="location" value="{{ $filters['location'] }}"
                                       placeholder="{{ __('messages.city_placeholder') }}"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                            </div>

                            <fieldset class="border-t border-slate-100 pt-5">
                                <legend class="text-sm font-semibold text-slate-700">{{ __('vacancies.employment_type') }}</legend>
                                <div class="mt-2.5 space-y-1">
                                    <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm text-slate-700 transition hover:bg-slate-50">
                                        <input type="radio" name="employment_type" value="" @checked($filters['employment_type'] === '')
                                               class="h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-200">
                                        {{ __('vacancies.employment_type_all') }}
                                    </label>
                                    @foreach ($employmentTypes as $type)
                                        <label class="flex cursor-pointer items-center gap-2.5 rounded-lg px-2 py-1.5 text-sm text-slate-700 transition hover:bg-slate-50">
                                            <input type="radio" name="employment_type" value="{{ $type->value }}" @checked($filters['employment_type'] === $type->value)
                                                   class="h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-200">
                                            {{ __('enums.employment_types.' . $type->value) }}
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>

                            <div class="border-t border-slate-100 pt-5">
                                <label for="filter-source" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('vacancies.source') }}</label>
                                <select id="filter-source" name="source"
                                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    <option value="" @selected($filters['source'] === '')>{{ __('vacancies.source_all') }}</option>
                                    <option value="manual" @selected($filters['source'] === 'manual')>{{ __('vacancies.source_local') }}</option>
                                    <option value="hh" @selected($filters['source'] === 'hh')>{{ __('vacancies.source_hh') }}</option>
                                </select>
                            </div>

                            <fieldset class="border-t border-slate-100 pt-5">
                                <legend class="text-sm font-semibold text-slate-700">{{ __('vacancies.salary_range') }}</legend>
                                <div class="mt-2.5 grid grid-cols-2 gap-2">
                                    <div>
                                        <label for="filter-salary-min" class="mb-1 block text-xs font-medium text-slate-500">{{ __('vacancies.from') }}</label>
                                        <input id="filter-salary-min" type="number" name="salary_min" min="0" step="1000"
                                               value="{{ $filters['salary_min'] }}"
                                               placeholder="0"
                                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                    </div>
                                    <div>
                                        <label for="filter-salary-max" class="mb-1 block text-xs font-medium text-slate-500">{{ __('vacancies.to') }}</label>
                                        <input id="filter-salary-max" type="number" name="salary_max" min="0" step="1000"
                                               value="{{ $filters['salary_max'] }}"
                                               placeholder="0"
                                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="mt-6 space-y-2 border-t border-slate-100 pt-5">
                            <button type="submit"
                                    class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                                {{ __('vacancies.filters_apply') }}
                            </button>
                            <a href="{{ route('vacancies.index') }}"
                               class="block rounded-xl border border-slate-200 px-5 py-2.5 text-center text-sm font-semibold transition {{ $hasFilters ? 'text-slate-600 hover:bg-slate-50' : 'pointer-events-none text-slate-300' }}">
                                {{ __('vacancies.reset_filters') }}
                            </a>
                        </div>
                    </form>
                </aside>

                <div class="min-w-0">
                    <div class="mb-4 hidden items-center justify-between gap-3 lg:flex">
                        <p class="text-sm font-semibold text-slate-600">{{ __('vacancies.found', ['count' => $vacancies->total()]) }}</p>
                        @if ($hasFilters)
                            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                                {{ __('vacancies.reset_filters') }}
                            </a>
                        @endif
                    </div>

                    @if ($hasFilters)
                        <div class="mb-4 flex flex-wrap items-center gap-2">
                            @if (filled($filters['q']))
                                <x-filter-chip :href="$filterUrl(['q'])" :label="__('vacancies.search_label')" :value="$filters['q']" />
                            @endif
                            @if (filled($filters['location']))
                                <x-filter-chip :href="$filterUrl(['location'])" :label="__('messages.city')" :value="$filters['location']" />
                            @endif
                            @if (filled($filters['employment_type']))
                                <x-filter-chip :href="$filterUrl(['employment_type'])" :label="__('vacancies.employment_type')" :value="__('enums.employment_types.' . $filters['employment_type'])" />
                            @endif
                            @if (filled($filters['source']))
                                <x-filter-chip :href="$filterUrl(['source'])" :label="__('vacancies.source')" :value="$filters['source'] === 'hh' ? __('vacancies.source_hh') : __('vacancies.source_local')" />
                            @endif
                            @if ($salaryChip !== null)
                                <x-filter-chip :href="$filterUrl(['salary_min', 'salary_max'])" :label="__('vacancies.salary_range')" :value="$salaryChip" />
                            @endif
                        </div>
                    @endif

                    @if ($vacancies->isEmpty())
                        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm sm:py-20">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7m-9.5 0h13A1.5 1.5 0 0 1 20 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-9A1.5 1.5 0 0 1 5.5 7Z"/>
                                    <path stroke-linecap="round" d="M4 12h16"/>
                                </svg>
                            </div>
                            <h2 class="mt-6 text-2xl font-bold text-slate-950">
                                {{ $hasFilters ? __('vacancies.not_found') : __('vacancies.none_new') }}
                            </h2>
                            <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">
                                @if ($hasFilters)
                                    {{ __('vacancies.search_hint') }}
                                @else
                                    {{ __('vacancies.none_hint') }}
                                @endif
                            </p>
                            @if ($hasFilters)
                                <a href="{{ route('vacancies.index') }}"
                                   class="mt-6 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                    {{ __('vacancies.reset_filters') }}
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($vacancies as $vacancy)
                                <article
                                    class="group relative rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-lg hover:shadow-slate-200/70 sm:p-7">
                                    <div class="flex items-start gap-3 sm:gap-5">
                                        <x-vacancy-company-avatar :vacancy="$vacancy"/>

                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <h2 class="break-words text-xl font-bold leading-snug text-slate-950 transition group-hover:text-blue-700 sm:text-2xl">
                                                            <a href="{{ route('vacancies.show', $vacancy) }}"
                                                               class="after:absolute after:inset-0">
                                                                {{ $vacancy->title }}
                                                            </a>
                                                        </h2>
                                                        @if ($vacancy->isInternship())
                                                            <span class="rounded-full bg-cyan-50 px-2.5 py-1 text-[11px] font-bold text-cyan-700">{{ __('vacancies.internship_badge') }}</span>
                                                        @endif
                                                        @if ($vacancy->isExternal())
                                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">{{ $vacancy->source->label() }}</span>
                                                        @endif
                                                    </div>
                                                     <p class="mt-1.5 break-words font-medium text-slate-500">{{ $vacancy->displayCompanyName() }}</p>
                                                </div>
                                                <div class="flex shrink-0 items-center gap-2">
                                                    <time class="text-xs font-medium text-slate-400"
                                                          datetime="{{ $vacancy->created_at->toDateString() }}">
                                                        {{ $vacancy->created_at->format('d.m.Y') }}
                                                    </time>
                                                    <x-favorite-button :vacancy="$vacancy"
                                                                       :is-favorite="in_array($vacancy->id, $favoriteVacancyIds)"
                                                                       class="relative z-10" />
                                                </div>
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
                                                    <span class="text-base font-semibold text-slate-500">{{ __('vacancies.salary_not_specified') }}</span>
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

                                            @if ($vacancy->isInternship())
                                                <div class="mt-3 flex flex-wrap gap-2 text-xs font-medium text-slate-600">
                                                    @if ($vacancy->duration_months)
                                                        <span class="rounded-full bg-slate-100 px-2.5 py-1">{{ $vacancy->duration_months }} {{ trans_choice('vacancies.months_count', $vacancy->duration_months, ['count' => $vacancy->duration_months]) }}</span>
                                                    @endif
                                                    @if ($vacancy->stipend)
                                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-emerald-700">{{ number_format($vacancy->stipend, 0, '.', ' ') }} ₸</span>
                                                    @endif
                                                    @if ($vacancy->application_deadline)
                                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-amber-700">{{ __('vacancies.deadline_until', ['date' => $vacancy->application_deadline->format('d.m.Y')]) }}</span>
                                                    @endif
                                                </div>
                                            @endif

                                            @if ($vacancy->description)
                                                <p class="mt-4 hidden max-w-3xl break-words text-sm leading-6 text-slate-600 sm:block">
                                                    {{ Str::limit(strip_tags($vacancy->description), 180) }}
                                                </p>
                                            @endif

                                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                                <span class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition group-hover:bg-blue-700">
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
                </div>
            </div>
        </section>
    </div>
@endsection
