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
                            <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">Alem Digital · Работодатель</p>
                        </div>
                        <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-5xl">Команда растёт вместе с вами</h1>
                        <p class="mt-4 max-w-xl text-sm leading-6 text-slate-300 sm:text-base">
                            Управляйте вакансиями, следите за воронкой найма и не пропускайте сильных кандидатов.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" disabled
                                class="cursor-not-allowed rounded-xl border border-white/15 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-400">
                            Найти кандидатов · Скоро
                        </button>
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
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">6</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">из 10 доступных публикаций</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Новые отклики</p>
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-bold text-blue-700">+12</span>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">34</p>
                    <p class="mt-3 text-xs font-medium text-emerald-600">На 24% больше за неделю</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">На рассмотрении</p>
                        <svg class="h-5 w-5 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">18</p>
                    <p class="mt-3 text-xs font-medium text-slate-400">5 ожидают ответа сегодня</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Просмотры</p>
                        <svg class="h-5 w-5 text-violet-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </div>
                    <p class="mt-3 text-3xl font-bold tracking-tight text-slate-950">2 480</p>
                    <p class="mt-3 text-xs font-medium text-emerald-600">+16% за последние 30 дней</p>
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

                        <div class="divide-y divide-slate-100">
                            <div class="grid gap-4 px-6 py-5 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-bold text-slate-950">Senior Backend Developer</h3>
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Активна</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-500">Алматы · Полная занятость · обновлена сегодня</p>
                                </div>
                                <div class="flex gap-6 text-sm sm:text-right">
                                    <div><span class="block font-bold text-slate-900">482</span><span class="text-xs text-slate-400">просмотра</span></div>
                                    <div><span class="block font-bold text-slate-900">16</span><span class="text-xs text-slate-400">откликов</span></div>
                                </div>
                                <button type="button" disabled aria-label="Действия скоро будут доступны"
                                        class="hidden h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 text-slate-400 sm:flex">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                                </button>
                            </div>
                            <div class="grid gap-4 px-6 py-5 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-bold text-slate-950">Product Designer</h3>
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Активна</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-500">Астана · Гибрид · обновлена 2 дня назад</p>
                                </div>
                                <div class="flex gap-6 text-sm sm:text-right">
                                    <div><span class="block font-bold text-slate-900">319</span><span class="text-xs text-slate-400">просмотров</span></div>
                                    <div><span class="block font-bold text-slate-900">11</span><span class="text-xs text-slate-400">откликов</span></div>
                                </div>
                                <button type="button" disabled aria-label="Действия скоро будут доступны"
                                        class="hidden h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 text-slate-400 sm:flex">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                                </button>
                            </div>
                            <div class="grid gap-4 px-6 py-5 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-bold text-slate-950">QA Automation Engineer</h3>
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">Истекает скоро</span>
                                    </div>
                                    <p class="mt-1 text-sm text-slate-500">Удалённо · Полная занятость · 5 дней осталось</p>
                                </div>
                                <div class="flex gap-6 text-sm sm:text-right">
                                    <div><span class="block font-bold text-slate-900">275</span><span class="text-xs text-slate-400">просмотров</span></div>
                                    <div><span class="block font-bold text-slate-900">7</span><span class="text-xs text-slate-400">откликов</span></div>
                                </div>
                                <button type="button" disabled aria-label="Действия скоро будут доступны"
                                        class="hidden h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 text-slate-400 sm:flex">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="19" cy="12" r="1.5"/></svg>
                                </button>
                            </div>
                        </div>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">Свежие отклики</p>
                                <h2 class="mt-2 text-xl font-bold text-slate-950">Новые кандидаты</h2>
                            </div>
                            <span class="w-fit rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-500">Демо-профили</span>
                        </div>
                        <div class="mt-6 grid gap-4 md:grid-cols-3">
                            <div class="rounded-2xl border border-slate-200 p-5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">АК</span>
                                    <div><h3 class="font-bold text-slate-950">Алия К.</h3><p class="text-xs text-slate-500">Frontend Developer</p></div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600">3 года опыта · React, TypeScript, Tailwind</p>
                                <span class="mt-4 inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">Совпадение 92%</span>
                            </div>
                            <div class="rounded-2xl border border-slate-200 p-5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-violet-100 font-bold text-violet-700">ДС</span>
                                    <div><h3 class="font-bold text-slate-950">Диас С.</h3><p class="text-xs text-slate-500">Backend Developer</p></div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600">5 лет опыта · PHP, Laravel, PostgreSQL</p>
                                <span class="mt-4 inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">Совпадение 88%</span>
                            </div>
                            <div class="rounded-2xl border border-slate-200 p-5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-amber-100 font-bold text-amber-700">МТ</span>
                                    <div><h3 class="font-bold text-slate-950">Мадина Т.</h3><p class="text-xs text-slate-500">Product Designer</p></div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600">4 года опыта · Figma, Research, Design System</p>
                                <span class="mt-4 inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">Совпадение 85%</span>
                            </div>
                        </div>
                    </article>
                </div>

                <aside class="space-y-6">
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center gap-4">
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 text-xl font-bold text-white">A</span>
                            <div>
                                <h2 class="font-bold text-slate-950">Alem Digital</h2>
                                <p class="mt-0.5 text-sm text-slate-500">IT и разработка</p>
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
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Новые отклики</span><strong class="text-slate-900">34</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 w-full rounded-full bg-blue-500"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Рассмотрение</span><strong class="text-slate-900">18</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 w-[53%] rounded-full bg-cyan-500"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Интервью</span><strong class="text-slate-900">7</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 w-[21%] rounded-full bg-violet-500"></div></div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm"><span class="text-slate-600">Предложение</span><strong class="text-slate-900">2</strong></div>
                                <div class="mt-2 h-2 rounded-full bg-slate-100"><div class="h-2 w-[6%] rounded-full bg-emerald-500"></div></div>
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
