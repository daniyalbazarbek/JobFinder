@extends('layouts.app')

@section('title', __('vacancies.create_title'))

@section('content')
    <div class="bg-[#f4f6f8]">
        <section class="border-b border-slate-800 bg-slate-950 text-white">
            <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
                <a href="{{ route('employer.dashboard') }}" class="text-sm font-semibold text-blue-300 transition hover:text-blue-200">{{ __('messages.back_to_dashboard') }}</a>
                <p class="mt-7 break-words text-xs font-semibold uppercase tracking-[0.22em] text-blue-300">{{ $company->name }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-5xl">{{ __('vacancies.new') }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">{{ __('vacancies.create_intro') }}</p>
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
            @include('employer.vacancies._form', [
                'vacancy' => null,
                'action' => route('employer.vacancies.store'),
                'method' => 'POST',
                'submitLabel' => __('vacancies.publish'),
            ])
        </section>
    </div>
@endsection
