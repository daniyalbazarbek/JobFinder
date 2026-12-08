@extends('layouts.app')

@section('title', __('auth.register_title'))

@section('content')
    <section class="relative isolate overflow-hidden bg-slate-50">
        <div class="absolute inset-x-0 top-0 -z-10 h-80 bg-gradient-to-b from-blue-100/80 to-transparent"></div>
        <div class="absolute -left-32 bottom-20 -z-10 h-80 w-80 rounded-full bg-blue-200/40 blur-3xl"></div>
        <div class="absolute -right-32 top-32 -z-10 h-80 w-80 rounded-full bg-indigo-200/40 blur-3xl"></div>

        <div class="mx-auto grid max-w-7xl items-start gap-12 px-4 py-10 sm:px-6 sm:py-12 lg:grid-cols-[1fr_600px] lg:py-16">
            <div class="hidden max-w-xl pt-14 lg:block">
                <span class="inline-flex rounded-full bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-700">
                    {{ __('auth.register_page.badge') }}
                </span>
                <h1 class="mt-6 text-5xl font-bold tracking-tight text-slate-900">
                    {{ __('auth.register_page.heading_before') }} <span class="text-blue-600">{{ __('auth.register_page.heading_highlight') }}</span>
                </h1>
                <p class="mt-5 text-lg leading-8 text-slate-600">
                    {{ __('auth.register_page.description') }}
                </p>

                <ul class="mt-10 space-y-5">
                    <li class="flex items-center gap-4 text-slate-700">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        {{ __('auth.register_page.benefit_access') }}
                    </li>
                    <li class="flex items-center gap-4 text-slate-700">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        {{ __('auth.register_page.benefit_management') }}
                    </li>
                    <li class="flex items-center gap-4 text-slate-700">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                            </svg>
                        </span>
                        {{ __('auth.register_page.benefit_profile') }}
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-xl shadow-slate-200/60 sm:p-10">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">{{ __('auth.new_account') }}</p>
                    <h2 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ __('auth.create_profile') }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ __('auth.register_page.instructions') }}</p>
                </div>

                <form action="{{ route('register.store') }}" method="POST" class="mt-8 space-y-5" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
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
                        <legend class="mb-3 text-sm font-semibold text-slate-700">{{ __('auth.i_want') }}</legend>
                        <div class="grid gap-3 md:grid-cols-2">
                            <label class="group cursor-pointer">
                                <input class="peer sr-only" type="radio" name="role" value="applicant" required @checked(old('role', 'applicant') === 'applicant')>
                                <span class="flex min-h-24 items-center gap-4 rounded-2xl border-2 border-slate-200 p-4 transition group-hover:border-blue-300 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-4 peer-focus-visible:ring-blue-100">
                                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 20v-1.5A3.5 3.5 0 0 0 12.5 15h-5A3.5 3.5 0 0 0 4 18.5V20m5.75-8.5a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5ZM16 8h5m-2.5-2.5v5" />
                                        </svg>
                                    </span>
                                     <span class="min-w-0">
                                         <span class="block font-bold text-slate-900">{{ __('auth.find_job') }}</span>
                                         <span class="mt-1 block text-xs text-slate-500">{{ __('auth.applicant_role') }}</span>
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
                                     <span class="min-w-0">
                                         <span class="block font-bold text-slate-900">{{ __('auth.find_employee') }}</span>
                                         <span class="mt-1 block text-xs text-slate-500">{{ __('auth.employer_role') }}</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </fieldset>
                    @error('role')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

                    <div id="company-name-field" class="hidden">
                        <label for="company_name" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('companies.name') }}</label>
                        <input
                            id="company_name"
                            name="company_name"
                            type="text"
                            autocomplete="organization"
                            value="{{ old('company_name') }}"
                            placeholder="{{ __('companies.name_placeholder') }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                        >
                        <p class="mt-2 text-xs text-slate-500">{{ __('companies.account_note') }}</p>
                        @error('company_name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('users.name') }}</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            autocomplete="name"
                            required
                            value="{{ old('name') }}"
                            placeholder="{{ __('users.name_placeholder') }}"
                            class="w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('name') border-red-300 @else border-slate-200 @enderror"
                        >
                        @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.email') }}</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            autocomplete="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="{{ __('auth.email_placeholder') }}"
                            class="w-full rounded-xl border bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('email') border-red-300 @else border-slate-200 @enderror"
                        >
                        @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.password_label') }}</label>
                            <div class="relative">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                    minlength="8"
                                    placeholder="{{ __('auth.password_min') }}"
                                    class="w-full rounded-xl border bg-slate-50 px-4 py-3.5 pr-12 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100 @error('password') border-red-300 @else border-slate-200 @enderror"
                                >
                                <x-password-toggle target="password" />
                            </div>
                            @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">{{ __('auth.confirm_password') }}</label>
                            <div class="relative">
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                    minlength="8"
                                    placeholder="{{ __('auth.repeat_password') }}"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 pr-12 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-100"
                                >
                                <x-password-toggle target="password_confirmation" />
                            </div>
                        </div>
                    </div>

                    <label class="flex cursor-pointer items-start gap-3 text-sm leading-6 text-slate-600">
                        <input required name="terms" type="checkbox" class="mt-1 h-4 w-4 shrink-0 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>{{ __('auth.accept_terms_before') }} <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="font-semibold text-blue-600 hover:text-blue-700">{{ __('auth.terms') }}</a> {{ __('auth.accept_terms_after') }}</span>
                    </label>
                    @error('terms')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        {{ __('auth.create_account') }}
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-500">
                    {{ __('auth.has_account') }}
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">{{ __('auth.login') }}</a>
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
