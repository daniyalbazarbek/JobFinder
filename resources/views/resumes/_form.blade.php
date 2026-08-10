@php
    $resume = $resume ?? null;
    $method = strtoupper($method ?? 'POST');
    $button = $button ?? 'Сохранить резюме';

    $field = fn (string $name, $default = '') => old($name, $resume?->$name ?? $default);
    $skillsValue = old('skills', $resume ? implode(', ', $resume->skills ?? []) : '');
    $currencyValue = old('currency', $resume?->currency ?? 'KZT');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div>
        <h2 class="text-xl font-bold text-slate-900">Основная информация</h2>
        <p class="mt-1 text-sm text-slate-500">Укажите желаемую позицию и контактные данные.</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">Желаемая должность</label>
            <input id="title" name="title" type="text" value="{{ $field('title') }}" placeholder="Например, PHP-разработчик"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">Телефон</label>
            <input id="phone" name="phone" type="tel" value="{{ $field('phone') }}" placeholder="+7 700 000 00 00"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">Город</label>
            <input id="city" name="city" type="text" value="{{ $field('city') }}" placeholder="Алматы"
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
                <input id="experience_years" name="experience_years" type="number" min="0" max="60" value="{{ $field('experience_years') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('experience_years')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="summary" class="mb-2 block text-sm font-semibold text-slate-700">О себе</label>
                <textarea id="summary" name="summary" rows="5" placeholder="Опишите компании, должности и основные задачи"
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ $field('summary') }}</textarea>
                @error('summary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="skills" class="mb-2 block text-sm font-semibold text-slate-700">Навыки</label>
                <input id="skills" name="skills" type="text" value="{{ $skillsValue }}" placeholder="Laravel, MySQL, Docker"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <p class="mt-1 text-xs text-slate-400">Укажите навыки через запятую</p>
                @error('skills')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="education" class="mb-2 block text-sm font-semibold text-slate-700">Образование</label>
                <textarea id="education" name="education" rows="3" placeholder="Учебное заведение и специальность"
                          class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ $field('education') }}</textarea>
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
                <input id="expected_salary" name="expected_salary" type="number" value="{{ $field('expected_salary') }}" placeholder="500000"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('expected_salary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="currency" class="mb-2 block text-sm font-semibold text-slate-700">Валюта</label>
                <select id="currency" name="currency"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    <option value="KZT" @selected($currencyValue === 'KZT')>₸ — тенге (KZT)</option>
                    <option value="RUB" @selected($currencyValue === 'RUB')>₽ — рубли (RUB)</option>
                    <option value="USD" @selected($currencyValue === 'USD')>$ — доллары (USD)</option>
                </select>
                @error('currency')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <button type="submit"
            class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white transition hover:bg-blue-700">
        {{ $button }}
    </button>
</form>
