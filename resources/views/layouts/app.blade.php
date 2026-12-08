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
<a href="#main-content"
   class="sr-only z-[100] rounded-xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white focus:not-sr-only focus:absolute focus:left-4 focus:top-4">
    {{ __('messages.skip_to_content') }}
</a>
@include('partials.header')

<main id="main-content" class="min-w-0 flex-1">
    @auth('api')
        @if (! auth('api')->user()->hasVerifiedEmail())
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6">
                <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 10.4 13a2.7 2.7 0 0 0 3.2 0L21 7.5M5.5 19h13a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 18.5 5h-13A2.5 2.5 0 0 0 3 7.5v9A2.5 2.5 0 0 0 5.5 19Z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="font-semibold">{{ __('release.verify_title') }}</p>
                            <p class="mt-0.5 break-words leading-6 text-amber-800">
                                {{ __('release.verify_hint_email', ['email' => auth('api')->user()->email]) }}
                            </p>
                        </div>
                    </div>
                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('verification.send') }}" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                            @csrf
                            <button class="rounded-lg bg-amber-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-600">
                                {{ __('release.resend') }}
                            </button>
                        </form>
                        <a href="{{ route('verification.notice') }}"
                           class="rounded-lg border border-amber-300 bg-white/60 px-3 py-2 text-xs font-semibold text-amber-900 transition hover:bg-white">
                            {{ __('release.verify_details') }}
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @endauth
    <x-flash />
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
