@php
    $resume = $resume ?? null;
    $method = strtoupper($method ?? 'POST');
    $button = $button ?? __('resumes.save_action');

    $field = fn (string $name, $default = '') => old($name, $resume?->$name ?? $default);
    $skillsValue = old('skills', $resume ? implode(', ', $resume->skills ?? []) : '');
    $currencyValue = old('currency', $resume?->currency ?? '');
    $academicInterestsValue = old('academic_interests', $resume ? implode(', ', $resume->academic_interests ?? []) : '');
    $languagesValue = old('languages', $resume ? implode(', ', $resume->languages ?? []) : '');
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-8 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-10">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if (! $resume)
        <section data-resume-autofill data-endpoint="{{ route('resumes.autofill') }}"
                 data-loading="{{ __('resume_ai.loading') }}" data-done="{{ __('resume_ai.done') }}"
                 data-empty="{{ __('resume_ai.empty') }}" data-error="{{ __('resume_ai.error') }}" data-select="{{ __('resume_ai.select') }}"
                 class="space-y-4 rounded-2xl border border-blue-200 bg-blue-50 p-5">
            <h2 class="text-xl font-bold text-slate-900">{{ __('resume_ai.title') }}</h2>
            <p class="text-sm text-slate-600">{{ __('resume_ai.hint') }}</p>
            <div data-resume-file-slot></div>
            <label class="flex items-start gap-3 text-sm text-slate-700">
                <input type="checkbox" data-resume-consent class="mt-1 h-4 w-4">
                <span>{{ __('resume_ai.consent') }}</span>
            </label>
            <button type="button" data-resume-autofill-button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white disabled:opacity-50">{{ __('resume_ai.action') }}</button>
            <p data-resume-autofill-status role="status" class="text-sm text-slate-700"></p>
        </section>
    @endif

    <div>
        <h2 class="text-xl font-bold text-slate-900">{{ __('resumes.basic_info') }}</h2>
        <p class="mt-1 text-sm text-slate-500">{{ __('resumes.basic_info_hint') }}</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.desired_position') }}</label>
            <input id="title" name="title" type="text" value="{{ $field('title') }}" placeholder="{{ __('resumes.position_placeholder') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('users.phone') }}</label>
            <input id="phone" name="phone" type="tel" value="{{ $field('phone') }}" placeholder="{{ __('resumes.phone_placeholder') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="city" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('messages.city') }}</label>
            <input id="city" name="city" type="text" value="{{ $field('city') }}" placeholder="{{ __('messages.city_placeholder') }}"
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('city')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @include('resumes._sections', ['resume' => $resume])

    <section class="space-y-5 border-t border-slate-200 pt-8">
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ __('resumes.academic_profile') }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ __('resumes.academic_profile_hint') }}</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="university" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.university') }}</label>
                <input id="university" name="university" type="text" maxlength="255" value="{{ $field('university') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('university')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="faculty" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.faculty') }}</label>
                <input id="faculty" name="faculty" type="text" maxlength="255" value="{{ $field('faculty') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('faculty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="study_program" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.study_program') }}</label>
                <input id="study_program" name="study_program" type="text" maxlength="255" value="{{ $field('study_program') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('study_program')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="study_year" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.study_year') }}</label>
                    <input id="study_year" name="study_year" type="number" min="1" max="6" value="{{ $field('study_year') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('study_year')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="graduation_year" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.graduation_year') }}</label>
                    <input id="graduation_year" name="graduation_year" type="number" min="2000" max="2100" value="{{ $field('graduation_year') }}"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    @error('graduation_year')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="gpa" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.gpa') }}</label>
                <input id="gpa" name="gpa" type="number" min="0" max="5" step="0.01" value="{{ $field('gpa') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('gpa')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="availability" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.availability') }}</label>
                <input id="availability" name="availability" type="text" maxlength="255" value="{{ $field('availability') }}" placeholder="{{ __('resumes.availability_hint') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('availability')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="academic_interests" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.academic_interests') }}</label>
                <input id="academic_interests" name="academic_interests" type="text" value="{{ $academicInterestsValue }}" placeholder="{{ __('resumes.academic_interests_hint') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('academic_interests')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="languages" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.languages') }}</label>
                <input id="languages" name="languages" type="text" value="{{ $languagesValue }}" placeholder="{{ __('resumes.languages_hint') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('languages')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <input type="hidden" name="open_to_offers" value="0">
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <input type="checkbox" name="open_to_offers" value="1" @checked(old('open_to_offers', $resume?->open_to_offers ?? false))
                           class="mt-0.5 h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-200">
                    <span>
                        <span class="block text-sm font-semibold text-slate-900">{{ __('resumes.open_to_offers') }}</span>
                        <span class="mt-0.5 block text-sm text-slate-500">{{ __('resumes.open_to_offers_hint') }}</span>
                    </span>
                </label>
                @error('open_to_offers')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <div class="border-t border-slate-200 pt-8">
        <h2 class="text-xl font-bold text-slate-900">{{ __('resumes.experience_skills') }}</h2>
        <div class="mt-5 space-y-5">
            <div>
                <label for="experience_years" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.experience_years') }}</label>
                <input id="experience_years" name="experience_years" type="number" min="0" max="60" value="{{ $field('experience_years') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('experience_years')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="summary" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.about_you') }}</label>
                <textarea id="summary" name="summary" rows="5" placeholder="{{ __('resumes.summary_placeholder') }}"
                           class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ $field('summary') }}</textarea>
                @error('summary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="skills" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.skills') }}</label>
                <input id="skills" name="skills" type="text" value="{{ $skillsValue }}" placeholder="{{ __('resumes.skills_placeholder') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <p class="mt-1 text-xs text-slate-400">{{ __('resumes.skills_hint') }}</p>
                @error('skills')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="education" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('release.legacy_education') }}</label>
                <textarea id="education" name="education" rows="3" placeholder="{{ __('resumes.education_placeholder') }}"
                           class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ $field('education') }}</textarea>
                @error('education')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="border-t border-slate-200 pt-8">
        <h2 class="text-xl font-bold text-slate-900">{{ __('resumes.desired_salary') }}</h2>
        <div class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="expected_salary" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.amount') }}</label>
                <input id="expected_salary" name="expected_salary" type="number" value="{{ $field('expected_salary') }}" placeholder="{{ __('resumes.salary_placeholder') }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                @error('expected_salary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="currency" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('resumes.currency') }}</label>
                <select id="currency" name="currency"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    <option value="" @selected($currencyValue === '')>{{ __('resume_ai.currency_empty') }}</option>
                    <option value="KZT" @selected($currencyValue === 'KZT')>{{ __('resumes.currencies.KZT') }}</option>
                    <option value="RUB" @selected($currencyValue === 'RUB')>{{ __('resumes.currencies.RUB') }}</option>
                    <option value="USD" @selected($currencyValue === 'USD')>{{ __('resumes.currencies.USD') }}</option>
                </select>
                @error('currency')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div data-resume-file-section class="border-t border-slate-200 pt-8">
        <h2 class="text-xl font-bold text-slate-900">{{ __('resumes.resume_file') }}</h2>
        <div class="mt-5 space-y-3">
            @if ($resume?->has_file)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="min-w-0 break-all text-sm text-slate-700">{{ $resume->file_name }}</p>
                    <a href="{{ route('resumes.file.download', $resume) }}"
                       class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700">
                        {{ __('resumes.file_download') }}
                    </a>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_file" value="1"
                           class="h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-200">
                    {{ __('resumes.file_remove') }}
                </label>
            @endif
            <div>
                <input id="file" name="file" type="file" accept="application/pdf,.pdf"
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <p class="mt-1 text-xs text-slate-400">{{ __('resumes.file_hint') }}</p>
                @error('file')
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
