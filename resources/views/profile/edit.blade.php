@extends('layouts.app')

@section('title', __('profile.title') . ' — JobFinder')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-12">
        <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex min-w-0 items-center gap-4">
                @if ($user->avatar_url && preg_match('#^https?://#i', $user->avatar_url))
                    <img src="{{ $user->avatar_url }}" alt="" referrerpolicy="no-referrer" class="h-16 w-16 shrink-0 rounded-2xl object-cover">
                @else
                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-2xl font-bold text-blue-700" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                @endif
                <div class="min-w-0">
                    <p class="text-sm font-medium text-blue-600">{{ $user->role->label() }}</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight sm:text-3xl">{{ __('profile.title') }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ __('profile.intro') }}</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="shrink-0 text-sm font-semibold text-blue-600 hover:text-blue-800">{{ __('auth.account') }} &rarr;</a>
        </div>

        @if ($user->isApplicant())
            <div class="mb-6 flex flex-wrap gap-3">
                <a href="{{ route('applicant.dashboard') }}#resumes" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold hover:bg-slate-100">{{ __('profile.resumes') }}</a>
                <a href="{{ route('applicant.dashboard') }}#applications" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold hover:bg-slate-100">{{ __('profile.applications') }}</a>
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-2">
            <section id="personal" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold">{{ __('profile.personal') }}</h2>
                <form action="{{ route('profile.update') }}" method="POST" class="mt-5 space-y-4" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                    @csrf
                    @method('PATCH')
                    @foreach (['name' => ['text', __('profile.name')], 'email' => ['email', __('auth.email')], 'phone' => ['tel', __('profile.phone')], 'avatar_url' => ['url', __('profile.avatar_url')]] as $field => [$type, $label])
                        <div>
                            <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $user->$field) }}"
                                   @if (in_array($field, ['name', 'email'])) required @endif
                                   autocomplete="{{ ['name' => 'name', 'email' => 'email', 'phone' => 'tel', 'avatar_url' => 'url'][$field] }}"
                                   maxlength="{{ $field === 'phone' ? 20 : 255 }}"
                                   class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <div class="rounded-xl border {{ $user->hasVerifiedEmail() ? 'border-emerald-200 bg-emerald-50' : 'border-amber-200 bg-amber-50' }} p-4">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($user->hasVerifiedEmail())
                                <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-800">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                    </svg>
                                    {{ __('profile.email_verified') }}
                                </span>
                            @else
                                <span class="text-sm font-semibold text-amber-900">{{ __('profile.email_unverified') }}</span>
                                <span class="text-xs text-amber-800">{{ __('profile.email_unverified_hint') }}</span>
                            @endif
                        </div>
                        @unless ($user->hasVerifiedEmail())
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('verification.send') }}" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                                    @csrf
                                    <button class="rounded-lg bg-amber-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-800">
                                        {{ __('release.resend') }}
                                    </button>
                                </form>
                                <a href="{{ route('verification.notice') }}" class="text-xs font-semibold text-amber-900 underline underline-offset-2 hover:text-amber-800">
                                    {{ __('release.verify_details') }}
                                </a>
                            </div>
                        @endunless
                    </div>
                    <p class="text-xs text-slate-500">{{ __('profile.image_hint') }}</p>
                    <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">{{ __('profile.save') }}</button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <h2 class="text-lg font-bold">{{ __('profile.security') }}</h2>
                <form action="{{ route('profile.password') }}" method="POST" class="mt-5 space-y-4" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                    @csrf
                    @method('PUT')
                    @foreach (['current_password' => __('profile.current_password'), 'password' => __('profile.new_password'), 'password_confirmation' => __('auth.confirm_password')] as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
                            <div class="relative">
                                <input id="{{ $field }}" name="{{ $field }}" type="password" required
                                       autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                                       @if ($field !== 'current_password') minlength="8" @endif
                                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 pr-12 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                <x-password-toggle :target="$field" />
                            </div>
                            @error($field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <p class="text-xs text-slate-500">{{ __('auth.password_min') }}</p>
                    <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">{{ __('profile.change_password') }}</button>
                </form>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
                <h2 class="text-lg font-bold">{{ __('profile.notifications') }}</h2>
                <form action="{{ route('profile.notifications') }}" method="POST" class="mt-5 space-y-4" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="email_notifications_enabled" value="0">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <input type="checkbox" name="email_notifications_enabled" value="1"
                               @checked(old('email_notifications_enabled', $user->email_notifications_enabled))
                               class="mt-0.5 h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-200">
                        <span>
                            <span class="block text-sm font-semibold text-slate-900">{{ __('profile.email_notifications_label') }}</span>
                            <span class="mt-1 block text-sm leading-6 text-slate-500">{{ __('profile.email_notifications_hint', ['email' => $user->email]) }}</span>
                        </span>
                    </label>
                    @error('email_notifications_enabled')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">{{ __('profile.save') }}</button>
                </form>
            </section>

            @if ($user->isEmployer())
                <section id="company" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
                    <h2 class="text-lg font-bold">{{ __('profile.company') }}</h2>
                    <form action="{{ route('profile.company') }}" method="POST" class="mt-5 space-y-4" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                        @csrf
                        @method('PATCH')
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach (['name' => ['text', __('profile.company_name')], 'location' => ['text', __('profile.location')], 'website' => ['url', __('profile.website')], 'logo_url' => ['url', __('profile.logo_url')]] as $field => [$type, $label])
                                <div>
                                    <label for="company_{{ $field }}" class="mb-1.5 block text-sm font-medium text-slate-700">{{ $label }}</label>
                                    <input id="company_{{ $field }}" name="company[{{ $field }}]" type="{{ $type }}" value="{{ old('company.' . $field, $company?->$field) }}"
                                           maxlength="255" @if ($field === 'name') required @endif
                                           class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                    @error('company.' . $field)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                                </div>
                            @endforeach
                        </div>
                        <div>
                            <label for="company_description" class="mb-1.5 block text-sm font-medium text-slate-700">{{ __('profile.description') }}</label>
                            <textarea id="company_description" name="company[description]" rows="5" maxlength="10000" class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">{{ old('company.description', $company?->description) }}</textarea>
                            @error('company.description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <p class="text-xs text-slate-500">{{ __('profile.image_hint') }}</p>
                        <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">{{ __('profile.save') }}</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
