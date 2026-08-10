@extends('layouts.app')

@section('title', 'Кабинет соискателя - JobFinder')

@section('content')
    <div class="min-h-[calc(100vh-153px)] bg-slate-50">
        @if (session('status'))
            <div class="mx-auto max-w-7xl px-6 pt-6">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    {{ session('status') }}
                </div>
            </div>
        @endif
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>
            <div class="relative mx-auto max-w-7xl px-6 py-10 sm:py-14">
                <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-3">
                            <span class="h-px w-8 bg-blue-400"></span>
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">Кабинет соискателя</p>
                        </div>
                        <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-5xl">Следующий карьерный шаг начинается здесь</h1>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                            Следите за откликами, обновляйте резюме и находите предложения, которые подходят именно вам.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('vacancies.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">
                            Найти вакансии
                        </a>
                        <a href="{{ route('resumes.create') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-400">
                            Создать резюме
                            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-8 sm:py-10">
            <div class="grid gap-4 sm:grid-cols-3">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Активные отклики</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">8</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8.5A1.5 1.5 0 0 1 5.5 7h13A1.5 1.5 0 0 1 20 8.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-9ZM9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-emerald-600">+3 за эту неделю</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Просмотры резюме</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">124</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                <circle cx="12" cy="12" r="2.5"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-emerald-600">На 18% больше за месяц</p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Приглашения</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950">3</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5A1.5 1.5 0 0 1 5.5 5h13A1.5 1.5 0 0 1 20 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-11Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 7 7 5 7-5"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-xs font-medium text-slate-400">1 новое приглашение</p>
                </article>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div class="space-y-6">
                    <article class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Основное резюме</p>
                                @if ($resume)
                                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950">{{ $resume->title }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ collect([$resume->city, $resume->experience_years ? 'Опыт ' . $resume->experience_years . ' г.' : null, $resume->expected_salary ? number_format($resume->expected_salary, 0, '.', ' ') . ' ' . $resume->currency : null])->filter()->join(' · ') }}
                                    </p>
                                @else
                                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-950">Резюме ещё нет</h2>
                                    <p class="mt-1 text-sm text-slate-500">Создайте резюме, чтобы работодатели могли вас найти.</p>
                                @endif
                            </div>
                            @if ($resume)
                                <span class="w-fit rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">Опубликовано</span>
                            @endif
                        </div>
                        <div class="grid gap-6 p-6 sm:grid-cols-[1fr_auto] sm:items-end">
                            <div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-medium text-slate-700">Заполнение профиля</span>
                                    <span class="font-bold text-blue-600">{{ $completion }}%</span>
                                </div>
                                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full w-[{{ $completion }}%] rounded-full bg-gradient-to-r from-blue-600 to-cyan-400"></div>
                                </div>
                                <p class="mt-3 text-sm leading-6 text-slate-500">Заполните резюме, чтобы чаще появляться в поиске работодателей.</p>
                            </div>
                            @if ($resume)
                                <a href="{{ route('resumes.edit', $resume) }}"
                                   class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">
                                    Редактировать
                                </a>
                            @else
                                <a href="{{ route('resumes.create') }}"
                                   class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                    Создать резюме
                                </a>
                            @endif
                        </div>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">Текущий поиск</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">Последние отклики</h2>
                            </div>
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">Демо</span>
                        </div>

                        <div class="mt-6 divide-y divide-slate-100">
                            <div class="flex flex-col gap-3 py-4 first:pt-0 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">T</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">Frontend Developer</p>
                                        <p class="mt-0.5 text-sm text-slate-500">TechFlow · Алматы</p>
                                    </div>
                                </div>
                                <span class="w-fit rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">На рассмотрении</span>
                            </div>
                            <div class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-violet-600 text-sm font-bold text-white">N</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">React Developer</p>
                                        <p class="mt-0.5 text-sm text-slate-500">Nomad Systems · Удалённо</p>
                                    </div>
                                </div>
                                <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">Интервью</span>
                            </div>
                            <div class="flex flex-col gap-3 py-4 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-sm font-bold text-white">Q</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-slate-900">Junior Fullstack Developer</p>
                                        <p class="mt-0.5 text-sm text-slate-500">Qadam Digital · Астана</p>
                                    </div>
                                </div>
                                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Отправлен</span>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Подходят вам</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">Рекомендованные вакансии</h2>
                            </div>
                            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Смотреть все</a>
                        </div>
                        <div class="mt-6 grid gap-4 md:grid-cols-2">
                            <div class="rounded-2xl border border-slate-200 p-5 transition hover:border-blue-300 hover:shadow-md">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 font-bold text-cyan-700">A</span>
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Новое</span>
                                </div>
                                <h3 class="mt-4 font-bold text-slate-950">Middle Frontend Developer</h3>
                                <p class="mt-1 text-sm text-slate-500">Alem Labs · Алматы</p>
                                <p class="mt-4 font-semibold text-slate-900">от 650 000 ₸</p>
                            </div>
                            <div class="rounded-2xl border border-slate-200 p-5 transition hover:border-blue-300 hover:shadow-md">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 font-bold text-amber-700">B</span>
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">Удалённо</span>
                                </div>
                                <h3 class="mt-4 font-bold text-slate-950">React Engineer</h3>
                                <p class="mt-1 text-sm text-slate-500">BrightCode · Казахстан</p>
                                <p class="mt-4 font-semibold text-slate-900">от 800 000 ₸</p>
                            </div>
                        </div>
                    </article>
                </div>

                <aside class="space-y-6">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-slate-950">Сильный профиль</h2>
                            <span class="text-sm font-bold text-blue-600">3 из 5</span>
                        </div>
                        <div class="mt-5 space-y-4 text-sm">
                            <div class="flex items-center gap-3 text-slate-700">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>
                                </span>
                                Контактные данные
                            </div>
                            <div class="flex items-center gap-3 text-slate-700">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>
                                </span>
                                Опыт работы
                            </div>
                            <div class="flex items-center gap-3 text-slate-700">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>
                                </span>
                                Ключевые навыки
                            </div>
                            <div class="flex items-center gap-3 text-slate-400">
                                <span class="h-6 w-6 rounded-full border-2 border-slate-200"></span>
                                Портфолио
                            </div>
                            <div class="flex items-center gap-3 text-slate-400">
                                <span class="h-6 w-6 rounded-full border-2 border-slate-200"></span>
                                Рекомендации
                            </div>
                        </div>
                    </article>

                    <article class="overflow-hidden rounded-3xl bg-blue-600 p-6 text-white shadow-lg shadow-blue-600/15">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 12h18"/>
                            </svg>
                        </span>
                        <h2 class="mt-5 text-xl font-bold">Увеличьте шансы</h2>
                        <p class="mt-2 text-sm leading-6 text-blue-100">Актуальное резюме получает больше внимания и приглашений от компаний.</p>
                        <a href="{{ route('resumes.create') }}" class="mt-5 inline-flex items-center text-sm font-semibold text-white">
                            Добавить резюме
                            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </article>
                </aside>
            </div>
        </section>
    </div>
@endsection
