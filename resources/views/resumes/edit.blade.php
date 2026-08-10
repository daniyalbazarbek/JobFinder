@extends('layouts.app')

@section('title', 'Редактировать резюме — JobFinder')

@section('content')
    <section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
        <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-100">Ваш профиль</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight">Редактировать резюме</h1>
            <p class="mt-4 max-w-2xl text-blue-100">
                Обновите информацию о себе, чтобы работодатели могли вас найти.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-6 py-10 sm:py-14">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <p class="font-semibold">Исправьте ошибки в форме:</p>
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
            'button' => 'Обновить резюме',
        ])
    </section>
@endsection
