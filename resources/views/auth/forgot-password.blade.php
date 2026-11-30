@extends('layouts.app')

@section('title', __('auth.recovery_title'))

@section('content')
    <section class="relative isolate overflow-hidden bg-slate-50">
        <div class="absolute inset-x-0 top-0 -z-10 h-72 bg-gradient-to-b from-blue-100/80 to-transparent"></div>
        <div class="absolute -left-24 bottom-12 -z-10 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="absolute -right-24 top-20 -z-10 h-72 w-72 rounded-full bg-indigo-200/40 blur-3xl"></div>

        <div class="mx-auto flex max-w-7xl items-center justify-center px-4 py-10 sm:px-6 sm:py-12 lg:py-16">
            <div class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-10">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 10.4 13a2.7 2.7 0 0 0 3.2 0L21 7.5M5.5 19h13a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 18.5 5h-13A2.5 2.5 0 0 0 3 7.5v9A2.5 2.5 0 0 0 5.5 19Z" />
                    </svg>
                </div>

                <div class="mt-6">
                    <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('auth.recovery') }}</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ __('auth.forgot_password') }}</h1>
                    <p class="mt-3 leading-7 text-slate-500">
                        {{ __('auth.recovery_description') }}
                    </p>
                </div>

                @if (session('status'))
                    <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ route('password.email') }}" method="POST" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.email') }}</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 10.4 13a2.7 2.7 0 0 0 3.2 0L21 7.5M5.5 19h13a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 18.5 5h-13A2.5 2.5 0 0 0 3 7.5v9A2.5 2.5 0 0 0 5.5 19Z" />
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
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('email') border-red-300 @enderror"
                            >
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        {{ __('auth.send_reset_link') }}
                    </button>
                </form>

                <div class="mt-7 border-t border-slate-100 pt-6 text-center">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                        </svg>
                        {{ __('auth.back_to_login') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
