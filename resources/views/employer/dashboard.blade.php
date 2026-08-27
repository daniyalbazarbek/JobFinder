@extends('layouts.app')

@section('title', 'Кабинет работодателя - JobFinder')

@section('content')
    <div class="min-h-[calc(100vh-153px)] bg-[#f4f6f8]">
        <section class="relative overflow-hidden border-b border-slate-800 bg-slate-950 text-white">
            <div class="absolute inset-y-0 right-0 hidden w-1/3 opacity-20 lg:block"
                 style="background-image: linear-gradient(rgba(96, 165, 250, .28) 1px, transparent 1px), linear-gradient(90deg, rgba(96, 165, 250, .28) 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="absolute right-[12%] top-8 h-32 w-32 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="relative mx-auto max-w-7xl px-6 py-10 sm:py-14">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-500 text-sm font-bold">A</span>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">{{ $company?->name ?? 'Работодатель' }} · Работодатель</p>
                        </div>
                        <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-5xl">Команда растёт вместе с вами</h1>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                            Управляйте вакансиями, следите за воронкой найма и не пропускайте сильных кандидатов.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('employer.applications.index') }}"
                           class="rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            Отклики
                            @if ($applicationsCount > 0)
                                · {{ $applicationsCount }}
                            @endif
                        </a>
                        <a href="{{ route('employer.vacancies.create') }}"
                           class="rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/40 transition hover:bg-blue-400">
                            Разместить вакансию
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-8 sm:py-10">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Активные вакансии</p>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 ring-4 ring-emerald-50"></span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $vacancies->count() }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">опубликовано компанией</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Все отклики</p>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-700">{{ $pendingCount }} новых</span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $applicationsCount }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">по всем вакансиям</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">На рассмотрении</p>
                        <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $pendingCount }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">ожидают решения</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Принято</p>
                        <svg class="h-5 w-5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">{{ $acceptedCount }}</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">кандидатов принято</p>
                </article>
            </div>

            <div class="mt-6 grid gap-6 xl:grid-cols-[minmax(0,1fr)_360px]">
                <div class="space-y-6">
                    <article class="rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Публикации</p>
                                <h2 class="mt-1.5 text-xl font-bold text-slate-950">Активные вакансии</h2>
                            </div>
                            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Открыть каталог</a>
                        </div>

                        @if ($vacancies->isEmpty())
                            <div class="px-6 py-12 text-center">
                                <p class="font-semibold text-slate-900">Вакансий пока нет</p>
                                <p class="mt-1 text-sm text-slate-500">Разместите первую вакансию, чтобы получать отклики.</p>
                            </div>
                        @else
                            <div class="divide-y divide-slate-100">
                                @foreach ($vacancies as $vacancy)
                                    <div class="grid gap-4 px-6 py-5 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h3 class="font-bold text-slate-950">{{ $vacancy->title }}</h3>
                                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Активна</span>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-500">
                                                {{ collect([$vacancy->location, $vacancy->employment_type->label()])->filter()->join(' · ') }}
                                            </p>
                                        </div>
                                        <a href="{{ route('employer.applications.index') }}"
                                           class="flex gap-6 text-sm sm:text-right sm:hover:text-blue-700">
                                            <div><span class="block font-bold text-slate-900">{{ $vacancy->applications_count }}</span><span class="text-xs text-slate-400">откликов</span></div>
                                        </a>
                                        <a href="{{ route('vacancies.show', $vacancy) }}" aria-label="Смотреть вакансию"
                                           class="hidden h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:border-blue-300 hover:text-blue-700 sm:flex">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Свежие отклики</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">Новые кандидаты</h2>
                            </div>
                            <a href="{{ route('employer.applications.index') }}"
                               class="w-fit rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500 transition hover:bg-slate-200">Все отклики</a>
                        </div>

                        @if ($recentApplications->isEmpty())
                            <div class="mt-6 rounded-2xl border border-dashed border-slate-200 px-5 py-10 text-center">
                                <p class="font-semibold text-slate-900">Кандидатов пока нет</p>
                                <p class="mt-1 text-sm text-slate-500">Новые отклики появятся здесь.</p>
                            </div>
                        @else
                            <div class="mt-6 grid gap-4 md:grid-cols-3">
                                @foreach ($recentApplications as $application)
                                    <div class="rounded-2xl border border-slate-200 p-5">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                                                {{ mb_strtoupper(mb_substr($application->user->name, 0, 1)) }}
                                            </span>
                                            <div>
                                                <h3 class="font-bold text-slate-950">{{ $application->user->name }}</h3>
                                                <p class="text-xs text-slate-500">{{ $application->vacancy->title }}</p>
                                            </div>
                                        </div>
                                        <p class="mt-4 text-sm leading-6 text-slate-600">
                                            {{ $application->resume?->skills ? implode(', ', array_slice($application->resume->skills, 0, 3)) : 'Резюме без навыков' }}
                                        </p>
                                        <x-application-status :status="$application->status" class="mt-4" />
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                </div>

                <aside class="space-y-6">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 text-xl font-bold text-white">
                                {{ $company ? mb_strtoupper(mb_substr($company->name, 0, 1)) : 'A' }}
                            </span>
                            <div>
                                <h2 class="font-bold text-slate-950">{{ $company?->name ?? 'Ваша компания' }}</h2>
                                <p class="mt-0.5 text-sm text-slate-500">{{ $company?->location ?? 'Профиль не заполнен' }}</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <div class="flex items-center justify-between text-sm"><span class="font-medium text-slate-700">Профиль компании</span><span class="font-bold text-blue-600">80%</span></div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100"><div class="h-full w-4/5 rounded-full bg-blue-600"></div></div>
                            <p class="mt-3 text-sm leading-6 text-slate-500">Добавьте фотографии офиса и преимущества работы в компании.</p>
                        </div>
                        <button type="button" disabled class="mt-5 w-full cursor-not-allowed rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-400">Редактирование скоро</button>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-slate-950">Воронка найма</h2>
                            <span class="text-xs font-medium text-slate-400">30 дней</span>
                        </div>
                        <div class="mt-6 space-y-5">
                            @php
                                $funnelMax = max($pendingCount, $reviewedCount, $acceptedCount, $rejectedCount, 1);
                            @endphp
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Новые отклики</span><strong class="text-slate-900">{{ $pendingCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-blue-500" style="width: {{ round($pendingCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Рассмотрение</span><strong class="text-slate-900">{{ $reviewedCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-cyan-500" style="width: {{ round($reviewedCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Принят</span><strong class="text-slate-900">{{ $acceptedCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-emerald-500" style="width: {{ round($acceptedCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Отклонён</span><strong class="text-slate-900">{{ $rejectedCount }}</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-red-400" style="width: {{ round($rejectedCount / $funnelMax * 100) }}%"></div></div>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-3xl bg-slate-900 p-6 text-white shadow-lg">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-300">Быстрый старт</p>
                        <h2 class="mt-3 text-xl font-bold">Найдите нового сотрудника</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-300">Опубликуйте вакансию и получите первые отклики от специалистов.</p>
                        <a href="{{ route('employer.vacancies.create') }}" class="mt-5 block w-full rounded-xl bg-white py-3 text-center text-sm font-semibold text-slate-950 transition hover:bg-blue-50">Разместить вакансию</a>
                    </article>
                </aside>
            </div>
        </section>
    </div>
@endsection
