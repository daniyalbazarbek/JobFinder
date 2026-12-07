<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobFinder')</title>
    <meta name="description" content="@yield('meta_description', __('release.meta_description'))">
    <meta property="og:title" content="@yield('title', 'JobFinder')">
    <meta property="og:description" content="@yield('meta_description', __('release.meta_description'))">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @include('partials.theme-script')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen min-h-dvh flex-col bg-slate-50 font-sans text-slate-900 antialiased">
<header class="relative border-b border-slate-200 bg-white" data-mobile-nav>
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 sm:py-4">
        <a href="{{ route('home') }}" class="shrink-0 text-xl font-bold text-blue-600 sm:text-2xl">
            JobFinder
        </a>

        <div class="hidden items-center gap-5 text-sm font-medium text-slate-700 lg:flex xl:gap-6">
            <a href="{{ route('vacancies.index') }}" class="hover:text-blue-600">{{ __('vacancies.nav') }}</a>
            <a href="{{ route('companies.index') }}" class="hover:text-blue-600">{{ __('companies.nav') }}</a>
            @if (!auth('api')->check() || auth('api')->user()->isApplicant())
                <a href="{{ route('favorites.index') }}" class="hover:text-blue-600">{{ __('favorites.nav') }}</a>
                <a href="{{ route('resumes.create') }}" class="hover:text-blue-600">{{ __('resumes.create_action') }}</a>
            @endif
            <a href="{{ route('employers.index') }}" class="hover:text-blue-600">{{ __('employers.nav') }}</a>
        </div>

        <div class="hidden min-w-0 items-center gap-3 lg:flex">
            <x-chat-link :unread-count="$unreadMessagesCount ?? 0" />
            <x-notification-bell :unread-count="$unreadNotificationsCount" />
            <x-theme-toggle />
            <div class="flex shrink-0 items-center rounded-lg border border-slate-200 p-0.5" aria-label="{{ __('messages.language') }}">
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
                <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-slate-700 hover:text-blue-600">{{ __('profile.title') }}</a>
                <a href="{{ auth('api')->user()->isEmployer() ? route('employer.dashboard') : route('applicant.dashboard') }}"
                   class="max-w-40 truncate rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 xl:max-w-56 xl:px-4">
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
                   class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 xl:px-4">
                     {{ __('auth.login') }}
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                     {{ __('auth.register') }}
                </a>
            @endauth
        </div>

        <div class="flex items-center gap-2 lg:hidden">
            <x-chat-link :unread-count="$unreadMessagesCount ?? 0" />
            <x-notification-bell :unread-count="$unreadNotificationsCount" />
            <x-theme-toggle />
            <button type="button" data-mobile-nav-toggle aria-controls="mobile-navigation" aria-expanded="false"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-blue-100">
                <span class="sr-only">{{ __('messages.menu') }}</span>
                <svg data-menu-open-icon class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
                <svg data-menu-close-icon class="hidden h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    </nav>

    <div id="mobile-navigation" data-mobile-nav-menu class="hidden border-t border-slate-200 bg-white px-4 pb-5 pt-3 shadow-lg lg:hidden">
        <div class="mx-auto max-w-7xl">
            <div class="grid gap-1 text-sm font-medium text-slate-700">
                <a href="{{ route('vacancies.index') }}" class="rounded-xl px-3 py-3 hover:bg-slate-50 hover:text-blue-600">{{ __('vacancies.nav') }}</a>
                <a href="{{ route('companies.index') }}" class="rounded-xl px-3 py-3 hover:bg-slate-50 hover:text-blue-600">{{ __('companies.nav') }}</a>
                @if (!auth('api')->check() || auth('api')->user()->isApplicant())
                    <a href="{{ route('favorites.index') }}" class="rounded-xl px-3 py-3 hover:bg-slate-50 hover:text-blue-600">{{ __('favorites.nav') }}</a>
                    <a href="{{ route('resumes.create') }}" class="rounded-xl px-3 py-3 hover:bg-slate-50 hover:text-blue-600">{{ __('resumes.create_action') }}</a>
                @endif
                <a href="{{ route('employers.index') }}" class="rounded-xl px-3 py-3 hover:bg-slate-50 hover:text-blue-600">{{ __('employers.nav') }}</a>
            </div>

            <div class="mt-3 border-t border-slate-100 pt-3">
                @auth('api')
                    <a href="{{ route('notifications.index') }}" class="block rounded-xl px-3 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        {{ __('notifications.nav') }}
                        @if (($unreadNotificationsCount ?? 0) > 0)
                            <span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-bold text-red-700">{{ $unreadNotificationsCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-50">{{ __('profile.title') }}</a>
                    <a href="{{ auth('api')->user()->isEmployer() ? route('employer.dashboard') : route('applicant.dashboard') }}"
                       class="block break-words rounded-xl px-3 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-50">
                        {{ auth('api')->user()->name }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="mt-1">
                        @csrf
                        <button type="submit" class="min-h-11 w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                            {{ __('auth.logout') }}
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="flex min-h-11 items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            {{ __('auth.login') }}
                        </a>
                        <a href="{{ route('register') }}" class="flex min-h-11 items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">
                            {{ __('auth.register') }}
                        </a>
                    </div>
                @endauth

                <div class="mt-4 flex items-center justify-between gap-4">
                    <span class="text-sm font-medium text-slate-500">{{ __('messages.language') }}</span>
                    <div class="flex items-center rounded-lg border border-slate-200 p-0.5">
                        @foreach (['ru', 'kk', 'en'] as $locale)
                            <form method="POST" action="{{ route('locale.switch', ['locale' => $locale]) }}">
                                @csrf
                                <button type="submit" title="{{ __('messages.languages.' . $locale) }}"
                                        class="min-h-10 min-w-10 rounded-md px-2 py-1 text-xs font-semibold uppercase {{ app()->getLocale() === $locale ? 'bg-blue-600 text-white' : 'text-slate-500 hover:bg-slate-100' }}"
                                        @if (app()->getLocale() === $locale) aria-current="true" @endif>{{ $locale }}</button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<main class="min-w-0 flex-1">
    @auth('api')
        @if (! auth('api')->user()->hasVerifiedEmail())
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
                <div class="flex flex-wrap items-center gap-3 rounded-xl bg-amber-50 p-4 text-sm text-amber-900">
                    <p>{{ __('release.verify_hint') }}</p>
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button class="font-semibold underline">{{ __('release.resend') }}</button>
                    </form>
                </div>
            </div>
        @endif
    @endauth
    @if (session('success') || session('error'))
        <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
            <div class="rounded-xl border px-4 py-3 text-sm font-semibold {{ session('success') ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-red-200 bg-red-50 text-red-700' }}">
                {{ session('success') ?? session('error') }}
            </div>
        </div>
    @endif
    @yield('content')
</main>

<footer class="border-t border-slate-200 bg-white">
    <div
        class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-sm text-slate-500 sm:px-6 md:flex-row md:items-center md:justify-between">
        <p>© {{ date('Y') }} JobFinder. {{ __('messages.footer_description') }}</p>
        <div class="flex gap-4">
            <a href="{{ route('help') }}" class="hover:text-blue-600">{{ __('messages.help') }}</a>
            <a href="{{ route('contacts') }}" class="hover:text-blue-600">{{ __('messages.contacts') }}</a>
        </div>
    </div>
</footer>
<x-assistant-widget />
</body>
</html>
