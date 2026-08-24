@extends('layouts.app')

@section('title', 'JobFinder — поиск работы')

@section('content')
    <section class="bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="mx-auto max-w-7xl px-6 py-16 lg:py-24">
            <div class="max-w-3xl">
                <p class="mb-4 text-sm font-semibold uppercase tracking-wide text-blue-100">
                    Работа для каждого
                </p>
                <h1 class="text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
                    Найди работу мечты уже сегодня
                </h1>
                <p class="mt-6 text-lg text-blue-100">
                    Ищите вакансии, изучайте компании и откликайтесь на предложения работодателей в одном месте.
                </p>
            </div>

            <form method="GET" action="{{ route('vacancies.index') }}" class="mt-10 grid gap-4 rounded-2xl bg-white p-4 shadow-xl md:grid-cols-[1fr_220px_auto]">
                <input
                    type="text"
                    name="q"
                    placeholder="Должность, компания или навык"
                    aria-label="Должность, компания или навык"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <input
                    type="text"
                    name="location"
                    placeholder="Город"
                    aria-label="Город"
                    class="rounded-xl border border-slate-200 px-4 py-3 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
                <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white hover:bg-blue-700">
                    Найти
                </button>
            </form>
        </div>
    </section>

    <section id="vacancies" class="mx-auto max-w-7xl px-6 py-14">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Вакансии</p>
                <h2 class="mt-2 text-3xl font-bold text-slate-900">Популярные вакансии</h2>
            </div>
            <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Смотреть все</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Frontend Developer</h3>
                        <p class="mt-1 text-sm text-slate-500">Tech Solutions</p>
                    </div>
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">Удалённо</span>
                </div>
                <p class="mt-5 text-2xl font-bold text-slate-900">от 450 000 ₸</p>
                <p class="mt-3 text-sm text-slate-600">React, JavaScript, Tailwind CSS, REST API</p>
                <button class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">Откликнуться</button>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Backend Developer</h3>
                        <p class="mt-1 text-sm text-slate-500">Digital Market</p>
                    </div>
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Офис</span>
                </div>
                <p class="mt-5 text-2xl font-bold text-slate-900">от 550 000 ₸</p>
                <p class="mt-3 text-sm text-slate-600">PHP, Laravel, MySQL, Docker</p>
                <button class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">Откликнуться</button>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">HR Manager</h3>
                        <p class="mt-1 text-sm text-slate-500">People Group</p>
                    </div>
                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">Гибрид</span>
                </div>
                <p class="mt-5 text-2xl font-bold text-slate-900">от 300 000 ₸</p>
                <p class="mt-3 text-sm text-slate-600">Подбор персонала, интервью, адаптация</p>
                <button class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700">Откликнуться</button>
            </article>
        </div>
    </section>

    <section id="companies" class="bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-6 py-14 md:grid-cols-3">
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">1 200+</p>
                <p class="mt-2 text-slate-600">активных вакансий</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">350+</p>
                <p class="mt-2 text-slate-600">компаний на платформе</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-6">
                <p class="text-3xl font-bold text-blue-600">8 000+</p>
                <p class="mt-2 text-slate-600">соискателей каждый месяц</p>
            </div>
        </div>
    </section>

    <section id="resume" class="mx-auto max-w-7xl px-6 py-14">
        <div class="rounded-3xl bg-slate-900 px-6 py-10 text-white md:px-10">
            <h2 class="text-3xl font-bold">Создайте резюме и получайте предложения</h2>
            <p class="mt-3 max-w-2xl text-slate-300">
                Заполните профиль, добавьте опыт и навыки, чтобы работодатели могли найти вас быстрее.
            </p>
            <a href="#" class="mt-6 inline-flex rounded-xl bg-white px-5 py-3 font-semibold text-slate-900 hover:bg-slate-100">
                Создать резюме
            </a>
        </div>
    </section>
@endsection
