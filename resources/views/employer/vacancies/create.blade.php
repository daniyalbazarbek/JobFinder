@extends('layouts.app')

@section('title', 'Разместить вакансию - JobFinder')

@section('content')
    <div class="min-h-[calc(100vh-153px)] bg-[#f4f6f8]">
        <section class="border-b border-slate-800 bg-slate-950 text-white">
            <div class="mx-auto max-w-5xl px-6 py-10 sm:py-14">
                <a href="{{ route('employer.dashboard') }}" class="text-sm font-semibold text-blue-300 transition hover:text-blue-200">← Вернуться в кабинет</a>
                <p class="mt-7 text-xs font-semibold uppercase tracking-[0.22em] text-blue-300">{{ $company->name }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-5xl">Новая вакансия</h1>
                <p class="mt-4 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">Заполните основные условия. После отправки вакансия сразу появится в каталоге.</p>
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-6 py-8 sm:py-10">
            <form action="{{ route('employer.vacancies.store') }}" method="POST" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
                @csrf

                @if ($errors->any())
                    <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                        <p class="font-semibold">Проверьте заполненные поля:</p>
                        <ul class="mt-2 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="space-y-7">
                    <div>
                        <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Название вакансии</label>
                        <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title') }}" placeholder="Например, Backend Developer"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Описание</label>
                        <textarea id="description" name="description" rows="8" placeholder="Расскажите о задачах, требованиях и команде"
                                  class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="employment_type" class="mb-2 block text-sm font-semibold text-slate-700">Тип занятости</label>
                            <select id="employment_type" name="employment_type" required
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                                @foreach ($employmentTypes as $type)
                                    <option value="{{ $type->value }}" @selected(old('employment_type') === $type->value)>{{ $type->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">Город или формат работы</label>
                            <input id="location" name="location" type="text" maxlength="255" value="{{ old('location') }}" placeholder="Алматы, удалённо"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                        </div>
                    </div>

                    <fieldset>
                        <legend class="text-sm font-semibold text-slate-700">Зарплата в тенге</legend>
                        <div class="mt-2 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="salary_from" class="sr-only">Зарплата от</label>
                                <input id="salary_from" name="salary_from" type="number" min="0" step="1" value="{{ old('salary_from') }}" placeholder="От"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                            </div>
                            <div>
                                <label for="salary_to" class="sr-only">Зарплата до</label>
                                <input id="salary_to" name="salary_to" type="number" min="0" step="1" value="{{ old('salary_to') }}" placeholder="До"
                                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                            </div>
                        </div>
                    </fieldset>
                </div>

                <div class="mt-10 flex flex-col-reverse gap-3 border-t border-slate-100 pt-7 sm:flex-row sm:justify-end">
                    <a href="{{ route('employer.dashboard') }}" class="rounded-xl border border-slate-200 px-6 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Отмена</a>
                    <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">Опубликовать вакансию</button>
                </div>
            </form>
        </section>
    </div>
@endsection
