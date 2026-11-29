@extends('layouts.app')
@section('title', $company->name . ' — JobFinder')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($company->description ?: $company->name . ' — ' . __('vacancies.nav')), 160))
@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6">
            <x-company-avatar :company="$company" size="lg" />
            <h1 class="mt-5 break-words text-3xl font-bold">{{ $company->name }}</h1>
            <p class="mt-2 text-slate-500">{{ $company->location }}</p>
            <p class="mt-5 whitespace-pre-line break-words">{{ $company->description }}</p>
            @if ($company->website)
                <a href="{{ $company->website }}" rel="noopener noreferrer" target="_blank" class="mt-4 inline-block text-blue-600">{{ __('companies.website') }}</a>
            @endif
        </div>
        <h2 class="my-6 text-2xl font-bold">{{ __('vacancies.active') }}</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($vacancies as $vacancy)
                <a href="{{ route('vacancies.show', $vacancy) }}" class="rounded-2xl border border-slate-200 bg-white p-6">
                    <h3 class="break-words text-lg font-bold text-blue-600">{{ $vacancy->title }}</h3>
                    <p class="mt-2 text-slate-500">{{ $vacancy->location }}</p>
                </a>
            @empty
                <p>{{ __('vacancies.none_active') }}</p>
            @endforelse
        </div>
    </section>
@endsection
