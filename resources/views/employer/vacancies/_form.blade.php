@php
    $selectedEmploymentType = old('employment_type', $vacancy?->employment_type?->value);
@endphp

<form action="{{ $action }}" method="POST" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-10">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="mb-8 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="font-semibold">{{ __('messages.check_fields') }}</p>
            <ul class="mt-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-7">
        <div>
            <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('vacancies.title_label') }}</label>
            <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $vacancy?->title) }}" placeholder="{{ __('vacancies.title_placeholder') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
        </div>

        <div>
            <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('vacancies.description') }}</label>
            <textarea id="description" name="description" rows="8" placeholder="{{ __('vacancies.description_placeholder') }}"
                      class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">{{ old('description', $vacancy?->description) }}</textarea>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="employment_type" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('vacancies.employment_type') }}</label>
                <select id="employment_type" name="employment_type" required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                    @foreach ($employmentTypes as $type)
                        <option value="{{ $type->value }}" @selected($selectedEmploymentType === $type->value)>{{ __('enums.employment_types.' . $type->value) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="location" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('vacancies.location') }}</label>
                <input id="location" name="location" type="text" maxlength="255" value="{{ old('location', $vacancy?->location) }}" placeholder="{{ __('vacancies.location_placeholder') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
            </div>
        </div>

        <fieldset>
            <legend class="text-sm font-semibold text-slate-700">{{ __('vacancies.salary_kzt') }}</legend>
            <div class="mt-2 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="salary_from" class="sr-only">{{ __('vacancies.salary_from_label') }}</label>
                    <input id="salary_from" name="salary_from" type="number" min="0" step="1" value="{{ old('salary_from', $vacancy?->salary_from) }}" placeholder="{{ __('vacancies.from') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>
                <div>
                    <label for="salary_to" class="sr-only">{{ __('vacancies.salary_to_label') }}</label>
                    <input id="salary_to" name="salary_to" type="number" min="0" step="1" value="{{ old('salary_to', $vacancy?->salary_to) }}" placeholder="{{ __('vacancies.to') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100">
                </div>
            </div>
        </fieldset>

        @if ($vacancy)
            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                <input type="hidden" name="is_active" value="0">
                <label for="is_active" class="flex cursor-pointer items-start gap-3">
                    <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $vacancy->is_active))
                           class="mt-1 h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-200">
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">{{ __('vacancies.is_active_label') }}</span>
                        <span class="mt-0.5 block text-sm text-slate-500">{{ __('vacancies.is_active_hint') }}</span>
                    </span>
                </label>
            </div>
        @endif
    </div>

    <div class="mt-10 flex flex-col-reverse gap-3 border-t border-slate-100 pt-7 sm:flex-row sm:justify-end">
        <a href="{{ route('employer.dashboard') }}" class="rounded-xl border border-slate-200 px-6 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('messages.cancel') }}</a>
        <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">{{ $submitLabel }}</button>
    </div>
</form>
