@extends('layouts.app')

@section('title', 'Кабинет работодателя — JobFinder')

@section('content')
    <section class="mx-auto min-h-[calc(100vh-153px)] max-w-7xl px-6 py-12">
        <div class="overflow-hidden rounded-3xl bg-slate-900 p-8 text-white shadow-xl sm:p-12">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-300">Работодатель</p>
            <h1 class="mt-3 text-3xl font-bold sm:text-4xl">Здравствуйте, {{ auth('api')->user()->name }}</h1>
            <p class="mt-4 max-w-2xl text-slate-300">
                Здесь будет управление компанией, вакансиями и откликами кандидатов.
            </p>
        </div>
    </section>
@endsection
