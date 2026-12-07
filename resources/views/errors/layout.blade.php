<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'JobFinder')</title>
    @include('partials.theme-script')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-900 antialiased">
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6">
        <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600 sm:text-2xl">JobFinder</a>
        <a href="{{ route('vacancies.index') }}" class="text-sm font-semibold text-slate-600 transition hover:text-blue-600">
            {{ __('vacancies.nav') }}
        </a>
    </div>
</header>

<main class="min-w-0 flex-1">
    @yield('content')
</main>

<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-sm text-slate-500 sm:px-6 md:flex-row md:items-center md:justify-between">
        <p>© {{ date('Y') }} JobFinder. {{ __('messages.footer_description') }}</p>
        <div class="flex gap-4">
            <a href="{{ route('help') }}" class="hover:text-blue-600">{{ __('messages.help') }}</a>
            <a href="{{ route('contacts') }}" class="hover:text-blue-600">{{ __('messages.contacts') }}</a>
        </div>
    </div>
</footer>
</body>
</html>
