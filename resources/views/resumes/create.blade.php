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
        <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
            Создание резюме находится в разработке. Ниже показан предварительный вид формы.
        </div>

        <form class="space-y-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <fieldset disabled class="space-y-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Основная информация</h2>
                    <p class="mt-1 text-sm text-slate-500">Укажите желаемую позицию и контактные данные.</p>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="resume-title" class="mb-2 block text-sm font-semibold text-slate-700">Желаемая должность</label>
                        <input id="resume-title" type="text" placeholder="Например, PHP-разработчик"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400">
                    </div>
                    <div>
                        <label for="resume-phone" class="mb-2 block text-sm font-semibold text-slate-700">Телефон</label>
                        <input id="resume-phone" type="tel" placeholder="+7 700 000 00 00"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400">
                    </div>
                    <div>
                        <label for="resume-city" class="mb-2 block text-sm font-semibold text-slate-700">Город</label>
                        <input id="resume-city" type="text" placeholder="Алматы"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400">
                    </div>
                </div>

                <div class="border-t border-slate-200 pt-8">
                    <h2 class="text-xl font-bold text-slate-900">Опыт и навыки</h2>
                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="resume-experience" class="mb-2 block text-sm font-semibold text-slate-700">Опыт работы</label>
                            <textarea id="resume-experience" rows="5" placeholder="Опишите компании, должности и основные задачи"
                                      class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400"></textarea>
                        </div>
                        <div>
                            <label for="resume-skills" class="mb-2 block text-sm font-semibold text-slate-700">Навыки</label>
                            <input id="resume-skills" type="text" placeholder="Laravel, MySQL, Docker"
                                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400">
                        </div>
                        <div>
                            <label for="resume-education" class="mb-2 block text-sm font-semibold text-slate-700">Образование</label>
                            <textarea id="resume-education" rows="3" placeholder="Учебное заведение и специальность"
                                      class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400"></textarea>
                        </div>
                    </div>
                </div>

                <button type="button" class="w-full cursor-not-allowed rounded-xl bg-slate-300 px-5 py-3.5 font-semibold text-slate-600">
                    Сохранение скоро появится
                </button>
            </fieldset>
        </form>
    </section>
@endsection
