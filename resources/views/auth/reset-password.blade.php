@extends('layouts.app')

@section('title', __('auth.reset_password_title'))

@section('content')
    <section class="relative isolate overflow-hidden bg-slate-50">
        <div class="absolute inset-x-0 top-0 -z-10 h-72 bg-gradient-to-b from-blue-100/80 to-transparent"></div>
        <div class="absolute -left-24 bottom-12 -z-10 h-72 w-72 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="absolute -right-24 top-20 -z-10 h-72 w-72 rounded-full bg-indigo-200/40 blur-3xl"></div>

        <div class="mx-auto flex max-w-7xl items-center justify-center px-4 py-10 sm:px-6 sm:py-12 lg:py-16">
            <div class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-10">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 10V8a5 5 0 0 1 10 0v2m-11.5 0h13A1.5 1.5 0 0 1 20 11.5v7a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-7A1.5 1.5 0 0 1 5.5 10Z"/>
                    </svg>
                </div>

                <div class="mt-6">
                    <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('auth.recovery') }}</p>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ __('auth.reset_password_heading') }}</h1>
                    <p class="mt-3 leading-7 text-slate-500">{{ __('auth.reset_password_description') }}</p>
                </div>

                <form action="{{ route('password.store') }}" method="POST" class="mt-8 space-y-5" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.email') }}</label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               value="{{ old('email', $email) }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('email') border-red-300 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.new_password') }}</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 pr-12 text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('password') border-red-300 @enderror">
                            <x-password-toggle target="password" />
                        </div>
                        <p class="mt-1 text-xs text-slate-400">{{ __('auth.password_min') }}</p>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.confirm_password') }}</label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required minlength="8"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 pr-12 text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                            <x-password-toggle target="password_confirmation" />
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        {{ __('auth.reset_password_action') }}
                    </button>
                </form>

                <div class="mt-7 border-t border-slate-100 pt-6 text-center">
                    <a href="{{ route('forgot-password') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                        {{ __('auth.request_new_reset_link') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
