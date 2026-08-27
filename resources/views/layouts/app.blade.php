<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JobFinder')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
<header class="border-b border-slate-200 bg-white">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
            JobFinder
        </a>

        <div class="hidden items-center gap-6 text-sm font-medium text-slate-700 md:flex">
            <a href="{{ route('vacancies.index') }}" class="hover:text-blue-600">Вакансии</a>
            <a href="{{ route('companies.index') }}" class="hover:text-blue-600">Компании</a>
            @if (!auth('api')->check() || auth('api')->user()->isApplicant())
                <a href="{{ route('resumes.create') }}" class="hover:text-blue-600">Создать резюме</a>
            @endif
            <a href="{{ route('employers.index') }}" class="hover:text-blue-600">Работодателям</a>
        </div>

        <div class="flex items-center gap-3">
            @auth('api')
                <a href="{{ auth('api')->user()->isEmployer() ? route('employer.dashboard') : route('applicant.dashboard') }}"
                   class="hidden rounded-lg px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:block">
                    {{ auth('api')->user()->name }}
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        Выйти
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="hidden rounded-lg px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:block">
                    Войти
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Регистрация
                </a>
            @endauth
        </div>
    </nav>
</header>

<main>
    @if (session('success') || session('error'))
        <div class="mx-auto max-w-7xl px-6 pt-5">
            <div class="rounded-xl border px-4 py-3 text-sm font-semibold {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-700' }}">
                {{ session('success') ?? session('error') }}
            </div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="border-t border-slate-200 bg-white">
    <div
        class="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-6 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
        <p>© {{ date('Y') }} JobFinder. Учебный проект сайта вакансий.</p>
        <div class="flex gap-4">
            <a href="#" class="hover:text-blue-600">Помощь</a>
            <a href="#" class="hover:text-blue-600">Контакты</a>
        </div>
    </div>
</footer>
</body>
</html>
