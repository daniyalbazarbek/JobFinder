@extends('layouts.app')

@section('title', 'Вакансии — JobFinder')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Каталог</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-900">Актуальные вакансии</h1>
            <p class="mt-4 max-w-2xl text-slate-600">
                Изучайте открытые позиции компаний и выбирайте подходящую работу.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-10 sm:py-14">
        <div class="mb-6 flex items-center justify-between gap-4">
            <p class="text-sm text-slate-500">Найдено вакансий: {{ $vacancies->total() }}</p>
        </div>

        @if ($vacancies->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <h2 class="text-xl font-bold text-slate-900">Активных вакансий пока нет</h2>
                <p class="mt-2 text-slate-500">Новые предложения появятся здесь после публикации.</p>
            </div>
        @else
            <div class="grid gap-6 lg:grid-cols-2">
                @foreach ($vacancies as $vacancy)
                    <article class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-lg font-bold text-blue-700">
                                {{ mb_strtoupper(mb_substr($vacancy->company->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-xl font-bold text-slate-900">
                                    <a href="{{ route('vacancies.show', $vacancy) }}" class="hover:text-blue-600">
                                        {{ $vacancy->title }}
                                    </a>
                                </h2>
                                <p class="mt-1 text-sm text-slate-500">{{ $vacancy->company->name }}</p>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2 text-sm">
                            <span class="rounded-full bg-slate-100 px-3 py-1.5 font-medium text-slate-700">
                                {{ $vacancy->employment_type->label() }}
                            </span>
                            @if ($vacancy->location)
                                <span class="rounded-full bg-blue-50 px-3 py-1.5 font-medium text-blue-700">
                                    {{ $vacancy->location }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-5 text-lg font-bold text-slate-900">
                            @if ($vacancy->salary_from && $vacancy->salary_to)
                                {{ number_format($vacancy->salary_from, 0, '.', ' ') }}–{{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency }}
                            @elseif ($vacancy->salary_from)
                                от {{ number_format($vacancy->salary_from, 0, '.', ' ') }} {{ $vacancy->currency }}
                            @elseif ($vacancy->salary_to)
                                до {{ number_format($vacancy->salary_to, 0, '.', ' ') }} {{ $vacancy->currency }}
                            @else
                                Зарплата не указана
                            @endif
                        </p>

                        @if ($vacancy->description)
                            <p class="mt-3 flex-1 text-sm leading-6 text-slate-600">
                                {{ \Illuminate\Support\Str::limit(strip_tags($vacancy->description), 150) }}
                            </p>
                        @endif

                        <a href="{{ route('vacancies.show', $vacancy) }}"
                           class="mt-6 inline-flex w-fit items-center font-semibold text-blue-600 hover:text-blue-700">
                            Подробнее
                            <span class="ml-2" aria-hidden="true">→</span>
                        </a>
                    </article>
                @endforeach
            </div>

            @if ($vacancies->hasPages())
                <div class="mt-10">
                    {{ $vacancies->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
