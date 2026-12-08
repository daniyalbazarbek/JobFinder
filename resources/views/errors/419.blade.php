@extends('errors.layout')

@section('title', __('errors.expired_title') . ' — JobFinder')

@section('content')
    <section class="mx-auto flex max-w-3xl flex-col items-center px-4 py-16 text-center sm:px-6 sm:py-24">
        <span class="text-7xl font-black tracking-tight text-amber-500 sm:text-8xl">419</span>
        <h1 class="mt-5 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('errors.expired_title') }}</h1>
        <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">{{ __('errors.expired') }}</p>
        <div class="mt-8 flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <button type="button" onclick="window.location.reload()"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                {{ __('errors.reload_page') }}
            </button>
            <a href="{{ route('home') }}"
               class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">
                {{ __('errors.back_home') }}
            </a>
        </div>
    </section>
@endsection
