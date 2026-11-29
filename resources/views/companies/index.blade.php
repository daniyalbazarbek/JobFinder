@extends('layouts.app')

@section('title', __('companies.page_title'))

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('employers.label') }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">{{ __('companies.heading') }}</h1>
            <p class="mt-4 max-w-2xl text-slate-600">
                {{ __('companies.intro') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
        @if ($companies->isEmpty())
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm sm:py-20">
                <h2 class="mt-6 text-2xl font-bold text-slate-950">{{ __('companies.none') }}</h2>
                <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">
                    {{ __('companies.none_hint') }}
                </p>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($companies as $company)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md sm:p-6">
                        <x-company-avatar :company="$company" size="lg" />

                        <h2 class="mt-5 break-words text-xl font-bold text-slate-900"><a href="{{ route('companies.show', $company) }}" class="hover:text-blue-600">{{ $company->name }}</a></h2>

                        @if ($company->location)
                            <p class="mt-1 break-words text-sm font-medium text-blue-600">{{ $company->location }}</p>
                        @endif

                        @if ($company->description)
                            <p class="mt-4 break-words text-sm leading-6 text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($company->description), 140) }}
                            </p>
                        @endif

                        <div class="mt-6 flex flex-wrap items-center gap-3 text-sm">
                            @if ($company->website)
                                <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                                    {{ __('companies.website') }}
                                </a>
                            @endif
                            <span class="inline-flex font-medium text-slate-400">
                                {{ trans_choice('companies.vacancy_count', $company->vacancies_count, ['count' => $company->vacancies_count]) }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
