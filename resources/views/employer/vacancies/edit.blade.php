@extends('layouts.app')

@section('title', __('vacancies.edit_title'))

@section('content')
    <div class="bg-[#f4f6f8]">
        <section class="border-b border-slate-800 bg-slate-950 text-white">
            <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
                <a href="{{ route('employer.dashboard') }}" class="text-sm font-semibold text-blue-300 transition hover:text-blue-200">{{ __('messages.back_to_dashboard') }}</a>
                <p class="mt-7 break-words text-xs font-semibold uppercase tracking-[0.22em] text-blue-300">{{ $company->name }}</p>
                <div class="mt-3 flex flex-wrap items-center gap-3">
                    <h1 class="text-3xl font-bold tracking-tight sm:text-5xl">{{ __('vacancies.edit_heading') }}</h1>
                    @unless ($vacancy->is_active)
                        <span class="rounded-full bg-amber-400/15 px-3 py-1 text-xs font-semibold text-amber-300">{{ __('vacancies.inactive') }}</span>
                    @endunless
                </div>
                <p class="mt-4 max-w-2xl break-words text-sm leading-6 text-slate-300 sm:text-base">{{ $vacancy->title }}</p>
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
            @include('employer.vacancies._form', [
                'vacancy' => $vacancy,
                'action' => route('employer.vacancies.update', $vacancy),
                'method' => 'PUT',
                'submitLabel' => __('messages.save'),
            ])

            <div class="mt-6 flex flex-col gap-4 rounded-3xl border border-red-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-7">
                <div>
                    <h2 class="font-bold text-slate-950">{{ __('vacancies.delete_heading') }}</h2>
                    <p class="mt-1 text-sm leading-6 text-slate-500">{{ __('vacancies.delete_hint') }}</p>
                </div>
                <form method="POST" action="{{ route('employer.vacancies.destroy', $vacancy) }}"
                      onsubmit="return confirm({{ \Illuminate\Support\Js::from(__('vacancies.delete_confirm')) }})">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-200 sm:w-auto">
                        {{ __('vacancies.delete_action') }}
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
