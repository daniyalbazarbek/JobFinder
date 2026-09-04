<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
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
            <a href="{{ route('vacancies.index') }}" class="hover:text-blue-600">{{ __('vacancies.nav') }}</a>
            <a href="{{ route('companies.index') }}" class="hover:text-blue-600">{{ __('companies.nav') }}</a>
            @if (!auth('api')->check() || auth('api')->user()->isApplicant())
                <a href="{{ route('resumes.create') }}" class="hover:text-blue-600">{{ __('resumes.create_action') }}</a>
            @endif
            <a href="{{ route('employers.index') }}" class="hover:text-blue-600">{{ __('employers.nav') }}</a>
        </div>

        <div class="flex items-center gap-3">
            <div class="flex items-center rounded-lg border border-slate-200 p-0.5" aria-label="{{ __('messages.language') }}">
                @foreach (['ru', 'kk', 'en'] as $locale)
                    <form method="POST" action="{{ route('locale.switch', ['locale' => $locale]) }}">
                        @csrf
                        <button type="submit" title="{{ __('messages.languages.' . $locale) }}"
                                class="rounded-md px-2 py-1 text-xs font-semibold uppercase {{ app()->getLocale() === $locale ? 'bg-blue-600 text-white' : 'text-slate-500 hover:bg-slate-100' }}"
                                @if (app()->getLocale() === $locale) aria-current="true" @endif>{{ $locale }}</button>
                    </form>
                @endforeach
            </div>
            @auth('api')
                <a href="{{ auth('api')->user()->isEmployer() ? route('employer.dashboard') : route('applicant.dashboard') }}"
                   class="hidden rounded-lg px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:block">
                    {{ auth('api')->user()->name }}
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        {{ __('auth.logout') }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                   class="hidden rounded-lg px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:block">
                     {{ __('auth.login') }}
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                     {{ __('auth.register') }}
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
        <p>© {{ date('Y') }} JobFinder. {{ __('messages.footer_description') }}</p>
        <div class="flex gap-4">
            <a href="#" class="hover:text-blue-600">{{ __('messages.help') }}</a>
            <a href="#" class="hover:text-blue-600">{{ __('messages.contacts') }}</a>
        </div>
    </div>
</footer>
</body>
</html>
