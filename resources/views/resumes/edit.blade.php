@extends('layouts.app')

@section('title', __('resumes.edit_title'))

@section('content')
    <section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-100">{{ __('resumes.your_profile') }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">{{ __('resumes.edit_heading') }}</h1>
            <p class="mt-4 max-w-2xl text-blue-100">
                {{ __('resumes.edit_description') }}
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-10 sm:px-6 sm:py-14">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <p class="font-semibold">{{ __('messages.fix_errors') }}</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('resumes._form', [
            'resume' => $resume,
            'action' => route('resumes.update', $resume),
            'method' => 'PUT',
            'button' => __('resumes.update_action'),
        ])
    </section>
@endsection
