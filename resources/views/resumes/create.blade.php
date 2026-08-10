@extends('layouts.app')

@section('title', 'Создать резюме — JobFinder')

@section('content')
    <section class="bg-gradient-to-br from-blue-600 to-indigo-700 text-white">
        <div class="mx-auto max-w-7xl px-6 py-12 sm:py-16">
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-100">Ваш профиль</p>
            <h1 class="mt-2 text-4xl font-bold tracking-tight">Создайте резюме</h1>
            <p class="mt-4 max-w-2xl text-blue-100">
                Расскажите о своём опыте и навыках, чтобы работодатели могли вас найти.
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

        <form method="POST" action="{{ route('resumes.store') }}" class="space-y-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            @csrf

            <div>
                <h2 class="text-xl font-bold text-slate-900">Основная информация</h2>
                <p class="mt-1 text-sm text-slate-500">Укажите желаемую позицию и контактные данные.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Желаемая должность</label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" placeholder="Например, PHP-разработчик"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Телефон</label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+7 700 000 00 00"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">Город</label>
                    <input id="city" name="city" type="text" value="{{ old('city') }}" placeholder="Алматы"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('city')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-t border-slate-200 pt-8">
                <h2 class="text-xl font-bold text-slate-900">Опыт и навыки</h2>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="experience_years" class="mb-2 block text-sm font-semibold text-slate-700">Опыт работы (лет)</label>
                        <input id="experience_years" name="experience_years" type="number" min="0" max="60" value="{{ old('experience_years') }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        @error('experience_years')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="summary" class="mb-2 block text-sm font-semibold text-slate-700">О себе</label>
                        <textarea id="summary" name="summary" rows="5" placeholder="Опишите компании, должности и основные задачи"
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('summary') }}</textarea>
                        @error('summary')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="skills" class="mb-2 block text-sm font-semibold text-slate-700">Навыки</label>
                        <input id="skills" name="skills" type="text" value="{{ old('skills') }}" placeholder="Laravel, MySQL, Docker"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <p class="mt-1 text-xs text-slate-400">Укажите навыки через запятую</p>
                        @error('skills')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="education" class="mb-2 block text-sm font-semibold text-slate-700">Образование</label>
                        <textarea id="education" name="education" rows="3" placeholder="Учебное заведение и специальность"
                                  class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('education') }}</textarea>
                        @error('education')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-8">
                <h2 class="text-xl font-bold text-slate-900">Желаемая зарплата</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="expected_salary" class="mb-2 block text-sm font-semibold text-slate-700">Сумма</label>
                        <input id="expected_salary" name="expected_salary" type="number" value="{{ old('expected_salary') }}" placeholder="500000"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        @error('expected_salary')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="currency" class="mb-2 block text-sm font-semibold text-slate-700">Валюта</label>
                        <select id="currency" name="currency"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="KZT" @selected(old('currency', 'KZT') === 'KZT')>₸ — тенге (KZT)</option>
                            <option value="RUB" @selected(old('currency') === 'RUB')>₽ — рубли (RUB)</option>
                            <option value="USD" @selected(old('currency') === 'USD')>$ — доллары (USD)</option>
                        </select>
                        @error('currency')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
                Сохранить резюме
            </button>
        </form>
    </section>
@endsection
