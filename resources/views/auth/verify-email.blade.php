@extends('layouts.app')

@section('title', __('release.verify_notice_heading') . ' — JobFinder')

@section('content')
    <section class="mx-auto flex max-w-5xl items-center justify-center px-4 py-10 sm:px-6 sm:py-16">
        <div class="w-full max-w-2xl rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-10">
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 10.4 13a2.7 2.7 0 0 0 3.2 0L21 7.5M5.5 19h13a2.5 2.5 0 0 0 2.5-2.5v-9A2.5 2.5 0 0 0 18.5 5h-13A2.5 2.5 0 0 0 3 7.5v9A2.5 2.5 0 0 0 5.5 19Z"/>
                </svg>
            </div>

            <p class="mt-6 text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('auth.account') }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('release.verify_notice_heading') }}</h1>
            <p class="mt-4 break-words text-base leading-7 text-slate-600">
                {{ __('release.verify_notice_intro', ['email' => $user->email]) }}
            </p>

            <div class="mt-6 break-words rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">{{ __('auth.email') }}</p>
                <p class="mt-1 break-all text-sm font-semibold text-slate-900">{{ $user->email }}</p>
            </div>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <form method="POST" action="{{ route('verification.send') }}" data-submit-loading data-loading-text="{{ __('messages.sending') }}" class="sm:flex-1">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-200">
                        {{ __('release.resend') }}
                    </button>
                </form>
                <a href="{{ route('profile.edit') }}#personal"
                   class="flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700 sm:flex-1">
                    {{ __('release.verify_change_email') }}
                </a>
            </div>

            <p class="mt-5 text-sm leading-6 text-slate-500">
                {{ __('release.verify_spam_hint') }}
            </p>

            <div class="mt-8 border-t border-slate-100 pt-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6"/>
                    </svg>
                    {{ __('release.verify_back_dashboard') }}
                </a>
            </div>
        </div>
    </section>
@endsection
