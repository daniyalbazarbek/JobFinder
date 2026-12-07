@extends('layouts.app')

@section('title', __('auth.login_title'))

@section('content')
    <section class="relative isolate overflow-hidden bg-slate-50">
        <div class="absolute inset-x-0 top-0 -z-10 h-72 bg-gradient-to-b from-blue-100/80 to-transparent"></div>
        <div class="absolute -left-24 top-20 -z-10 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="absolute -right-24 bottom-10 -z-10 h-72 w-72 rounded-full bg-indigo-200/40 blur-3xl"></div>

        <div
            class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-10 sm:px-6 sm:py-12 lg:grid-cols-[1fr_520px] lg:py-16">
            <div class="hidden max-w-xl lg:block">
                <span class="inline-flex rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                    {{ __('auth.login_page.badge') }}
                </span>
                <h1 class="mt-6 text-5xl font-bold tracking-tight text-slate-900">
                    {{ __('auth.login_page.welcome') }} <span class="text-blue-600">JobFinder</span>
                </h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">
                    {{ __('auth.login_page.description') }}
                </p>

                <div class="mt-10 grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-white bg-white/70 p-5 shadow-sm backdrop-blur">
                        <p class="text-3xl font-bold text-blue-600">{{ number_format($platformStats['vacancies'], 0, '.', ' ') }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ __('vacancies.active_count_label') }}</p>
                    </div>
                    <div class="rounded-2xl border border-white bg-white/70 p-5 shadow-sm backdrop-blur">
                        <p class="text-3xl font-bold text-blue-600">{{ number_format($platformStats['companies'], 0, '.', ' ') }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ __('companies.verified_count') }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-10">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('auth.account') }}</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ __('auth.login_account') }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ __('auth.login_page.instructions') }}</p>
                </div>

                <form action="{{ route('login.store') }}" method="POST" class="mt-8 space-y-5" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.email') }}</label>
                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 7.5 10.4 13a2.7 2.7 0 0 0 3.2 0L21 7.5M5.5 19h13a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 18.5 5h-13A2.5 2.5 0 0 0 3 7.5v9A2.5 2.5 0 0 0 5.5 19Z"/>
                            </svg>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                required
                                autofocus
                                value="{{ old('email') }}"
                                placeholder="{{ __('auth.email_placeholder') }}"
                                @error('email') aria-invalid="true" @enderror
                                class="w-full rounded-xl border bg-slate-50 py-3.5 pl-12 pr-4 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('email') border-red-300 @else border-slate-200 @enderror"
                            >
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-2 flex flex-col items-start gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                            <label for="password" class="block text-sm font-semibold text-slate-700">{{ __('auth.password_label') }}</label>
                            <a href="{{route('forgot-password')}}"
                               class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('auth.forgot_password') }}</a>
                        </div>
                        <div class="relative">
                            <svg
                                class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M7 10V8a5 5 0 0 1 10 0v2m-11.5 0h13A1.5 1.5 0 0 1 20 11.5v7a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-7A1.5 1.5 0 0 1 5.5 10Z"/>
                            </svg>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                placeholder="{{ __('auth.password_placeholder') }}"
                                @error('password') aria-invalid="true" @enderror
                                class="w-full rounded-xl border bg-slate-50 py-3.5 pl-12 pr-12 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('password') border-red-300 @else border-slate-200 @enderror"
                            >
                            <x-password-toggle target="password" />
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex w-fit cursor-pointer items-center gap-3 text-sm text-slate-600">
                        <input name="remember" type="checkbox"
                               class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        {{ __('auth.remember') }}
                    </label>

                    <button type="submit"
                            class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        {{ __('auth.login') }}
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-500">
                    {{ __('auth.no_account') }}
                    <a href="{{route('register')}}" class="font-semibold text-blue-600 hover:text-blue-700">{{ __('auth.register_action') }}</a>
                </p>
            </div>
        </div>
    </section>
@endsection
