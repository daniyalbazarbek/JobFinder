@extends('layouts.app')

@section('title', 'Регистрация — JobFinder')

@section('content')
    <section class="relative isolate overflow-hidden bg-slate-50">
        <div class="absolute inset-x-0 top-0 -z-10 h-80 bg-gradient-to-b from-blue-100/80 to-transparent"></div>
        <div class="absolute -left-32 bottom-20 -z-10 h-80 w-80 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="absolute -right-32 top-32 -z-10 h-80 w-80 rounded-full bg-indigo-200/40 blur-3xl"></div>

        <div class="mx-auto grid max-w-7xl items-start gap-12 px-6 py-12 lg:grid-cols-[1fr_600px] lg:py-16">
            <div class="hidden max-w-xl pt-14 lg:block">
                <span class="inline-flex rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                    Присоединяйтесь бесплатно
                </span>
                <h1 class="mt-6 text-5xl font-bold tracking-tight text-slate-900">
                    Возможности начинаются с <span class="text-blue-600">одного профиля</span>
                </h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">
                    Находите подходящую работу или сильных специалистов быстрее вместе с JobFinder.
                </p>

                <ul class="mt-10 space-y-5">
                    <li class="flex items-center gap-4 text-slate-700">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        Доступ к актуальным вакансиям и кандидатам
                    </li>
                    <li class="flex items-center gap-4 text-slate-700">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        Удобное управление откликами и предложениями
                    </li>
                    <li class="flex items-center gap-4 text-slate-700">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        Единый профиль для развития карьеры или команды
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-10">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">Новый аккаунт</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Создать профиль</h2>
                    <p class="mt-2 text-sm text-slate-500">Выберите роль и заполните данные для регистрации.</p>
                </div>

                <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <ul class="space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <fieldset>
                        <legend class="mb-3 text-sm font-semibold text-slate-700">Я хочу</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="group cursor-pointer">
                                <input class="peer sr-only" type="radio" name="role" value="applicant" required @checked(old('role', 'applicant') === 'applicant')>
                                <span class="flex min-h-24 items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition group-hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-100">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5A3.5 3.5 0 0 0 12.5 15h-5A3.5 3.5 0 0 0 4 18.5V20m5.75-8.5a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5ZM16 8h5m-2.5-2.5v5" />
                                        </svg>
                                    </span>
                                    <span>
                                        <span class="block font-bold text-slate-900">Найти работу</span>
                                        <span class="mt-1 block text-xs text-slate-500">Я соискатель</span>
                                    </span>
                                </span>
                            </label>

                            <label class="group cursor-pointer">
                                <input class="peer sr-only" type="radio" name="role" value="employer" required @checked(old('role') === 'employer')>
                                <span class="flex min-h-24 items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition group-hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-100">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 20V8.5A1.5 1.5 0 0 1 5.5 7H9V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7h3.5A1.5 1.5 0 0 1 20 8.5V20M8 20v-4h8v4M8 11h.01M12 11h.01M16 11h.01" />
                                        </svg>
                                    </span>
                                    <span>
                                        <span class="block font-bold text-slate-900">Найти сотрудника</span>
                                        <span class="mt-1 block text-xs text-slate-500">Я работодатель</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <div id="company-name-field" class="hidden">
                        <label for="company_name" class="mb-2 block text-sm font-semibold text-slate-700">Название компании</label>
                        <input
                            id="company_name"
                            name="company_name"
                            type="text"
                            autocomplete="organization"
                            value="{{ old('company_name') }}"
                            placeholder="Например, Alem Digital"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                        <p class="mt-2 text-xs text-slate-500">Компания будет привязана к вашему аккаунту работодателя.</p>
                    </div>

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">Имя</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            autocomplete="name"
                            required
                            value="{{ old('name') }}"
                            placeholder="Как вас зовут?"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="name@example.com"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Пароль</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                required
                                minlength="8"
                                placeholder="От 8 символов"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            >
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Подтвердите пароль</label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                required
                                minlength="8"
                                placeholder="Повторите пароль"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            >
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-slate-600">
                        <input required name="terms" type="checkbox" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>Я принимаю <a href="#" class="font-semibold text-blue-600 hover:text-blue-700">условия использования</a> и политику конфиденциальности.</span>
                    </label>

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        Создать аккаунт
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-500">
                    Уже есть аккаунт?
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Войти</a>
                </p>
            </div>
        </div>
    </section>

    <script>
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const companyField = document.getElementById('company-name-field');
        const companyInput = document.getElementById('company_name');

        const syncCompanyField = () => {
            const isEmployer = document.querySelector('input[name="role"]:checked')?.value === 'employer';
            companyField.classList.toggle('hidden', !isEmployer);
            companyInput.required = isEmployer;
        };

        roleInputs.forEach((input) => input.addEventListener('change', syncCompanyField));
        syncCompanyField();
    </script>
@endsection
