@extends('layouts.app')

@section('title', 'Компании — JobFinder')

@section('content')
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Работодатели</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight text-slate-900">Компании на JobFinder</h1>
            <p class="mt-4 max-w-2xl text-slate-600">
                Знакомьтесь с командами, которые развивают продукты и создают новые рабочие места.
            </p>
        </div>
    </section>

    @php
        $companies = [
            ['name' => 'Astana Digital', 'city' => 'Астана', 'description' => 'Разрабатывает цифровые сервисы для бизнеса и городских проектов.', 'color' => 'bg-blue-600'],
            ['name' => 'Almaty Cloud', 'city' => 'Алматы', 'description' => 'Облачная инфраструктура, DevOps и корпоративные платформы.', 'color' => 'bg-indigo-600'],
            ['name' => 'FinTech Labs', 'city' => 'Алматы', 'description' => 'Финансовые продукты для ежедневных платежей и управления деньгами.', 'color' => 'bg-emerald-600'],
            ['name' => 'Silk Way IT', 'city' => 'Шымкент', 'description' => 'Веб-разработка и автоматизация процессов для крупных компаний.', 'color' => 'bg-amber-500'],
            ['name' => 'DataBridge', 'city' => 'Астана', 'description' => 'Аналитика данных, машинное обучение и бизнес-интеллект.', 'color' => 'bg-violet-600'],
            ['name' => 'SmartLab', 'city' => 'Караганда', 'description' => 'Продуктовая команда, создающая мобильные и веб-приложения.', 'color' => 'bg-rose-600'],
        ];
    @endphp

    <section class="mx-auto max-w-7xl px-6 py-10 sm:py-14">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($companies as $company)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="{{ $company['color'] }} flex h-12 w-12 items-center justify-center rounded-xl text-lg font-bold text-white">
                        {{ mb_strtoupper(mb_substr($company['name'], 0, 1)) }}
                    </div>
                    <h2 class="mt-5 text-xl font-bold text-slate-900">{{ $company['name'] }}</h2>
                    <p class="mt-1 text-sm font-medium text-blue-600">{{ $company['city'] }}</p>
                    <p class="mt-4 text-sm leading-6 text-slate-600">{{ $company['description'] }}</p>
                    <span class="mt-6 inline-flex text-sm font-semibold text-slate-400">Профиль скоро появится</span>
                </article>
            @endforeach
        </div>
    </section>
@endsection
