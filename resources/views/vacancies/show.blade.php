@extends('layouts.app')

@section('title', $vacancy->title . ' — JobFinder')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-6">
            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                ← Все вакансии
            </a>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-6 py-10 lg:grid-cols-[minmax(0,1fr)_340px] lg:py-14">
        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <div class="flex items-start gap-5">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-xl font-bold text-blue-700">
                    {{ mb_strtoupper(mb_substr($vacancy->company->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-blue-600">{{ $vacancy->company->name }}</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        {{ $vacancy->title }}
                    </h1>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-2 text-sm">
                <span class="rounded-full bg-slate-100 px-3 py-1.5 font-medium text-slate-700">
                    {{ $vacancy->employment_type->label() }}
                </span>
                @if ($vacancy->location)
                    <span class="rounded-full bg-blue-50 px-3 py-1.5 font-medium text-blue-700">
                        {{ $vacancy->location }}
                    </span>
                @endif
            </div>

            <div class="mt-10 border-t border-slate-200 pt-8">
                <h2 class="text-xl font-bold text-slate-900">Описание вакансии</h2>
                <div class="mt-4 whitespace-pre-line leading-7 text-slate-600">{{ $vacancy->description ?: 'Описание пока не добавлено.' }}</div>
            </div>
        </article>

        <aside class="h-fit rounded-3xl bg-slate-900 p-6 text-white shadow-xl lg:sticky lg:top-6">
            <p class="text-sm font-semibold uppercase tracking-wider text-slate-400">Зарплата</p>
            <p class="mt-3 text-2xl font-bold">
                @if ($vacancy->salary_from && $vacancy->salary_to)
                    {{ number_format($vacancy->salary_from, 0, '.', ' ') }}–{{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency }}
                @elseif ($vacancy->salary_from)
                    от {{ number_format($vacancy->salary_from, 0, '.', ' ') }} {{ $vacancy->currency }}
                @elseif ($vacancy->salary_to)
                    до {{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency }}
                @else
                    Не указана
                @endif
            </p>

            <dl class="mt-8 space-y-5 border-t border-slate-700 pt-6 text-sm">
                <div>
                    <dt class="text-slate-400">Компания</dt>
                    <dd class="mt-1 font-semibold">{{ $vacancy->company->name }}</dd>
                </div>
                @if ($vacancy->location)
                    <div>
                        <dt class="text-slate-400">Локация</dt>
                        <dd class="mt-1 font-semibold">{{ $vacancy->location }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-slate-400">Опубликовано</dt>
                    <dd class="mt-1 font-semibold">{{ $vacancy->created_at->format('d.m.Y') }}</dd>
                </div>
            </dl>
        </aside>
    </section>
@endsection
