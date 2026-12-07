@extends('layouts.app')

@section('title', __('applications.page_title'))

@section('content')
    <div class="bg-slate-50">
        <section class="relative overflow-hidden bg-slate-950 text-white">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-blue-300">{{ __('employers.label_singular') }}</p>
                        <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">{{ __('applications.heading') }}</h1>
                        <p class="mt-3 max-w-xl text-sm leading-6 text-slate-300">
                            {{ __('applications.intro') }}
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('employer.vacancies.create') }}"
                           class="rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-400">
                            {{ __('vacancies.publish_action') }}
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($applications->isEmpty())
                <div class="rounded-3xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                    <h2 class="text-2xl font-bold text-slate-950">{{ __('applications.none') }}</h2>
                    <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-slate-500">
                        {{ __('applications.none_employer_hint') }}
                    </p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($applications as $application)
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex min-w-0 items-start gap-4">
                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-base font-bold text-white">
                                        {{ mb_strtoupper(mb_substr($application->user->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h2 class="break-words font-bold text-slate-950">{{ $application->user->name }}</h2>
                                            <x-application-status :status="$application->status" />
                                        </div>
                                        <p class="mt-1 break-words text-sm text-slate-500">
                                            {{ __('resumes.label') }}: <span class="font-medium text-slate-700">{{ $application->resume?->title }}</span>
                                        </p>
                                        <p class="mt-0.5 break-words text-sm text-slate-500">
                                            {{ __('vacancies.label') }}:
                                            @if ($application->vacancy->trashed())
                                                <span class="font-medium text-slate-700">{{ $application->vacancy->title }}</span>
                                                <span class="ml-1 rounded-full bg-amber-50 px-2 py-0.5 text-[11px] font-semibold text-amber-700">{{ __('vacancies.deleted_badge') }}</span>
                                            @else
                                                @if (! $application->vacancy->is_active)
                                                    <span class="text-xs text-amber-700">{{ __('release.closed') }}</span>
                                                @endif
                                                <a href="{{ route('vacancies.show', $application->vacancy) }}" class="font-medium text-blue-600 hover:text-blue-700">
                                                    {{ $application->vacancy->title }}
                                                </a>
                                            @endif
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-400">{{ __('applications.submitted_at', ['date' => $application->created_at->format('d.m.Y H:i')]) }}</p>

                                        @if ($application->cover_letter)
                                            <p class="mt-3 max-w-2xl break-words text-sm leading-6 text-slate-600">{{ $application->cover_letter }}</p>
                                        @endif

                                        @if ($application->resume)
                                            @include('resumes._history', ['resume' => $application->resume])
                                            <p class="mt-3 break-words text-xs text-slate-400">
                                                {{ collect([$application->resume->city, $application->resume->experience_years ? trans_choice('resumes.experience_count', $application->resume->experience_years, ['count' => $application->resume->experience_years]) : null, $application->resume->expected_salary ? number_format($application->resume->expected_salary, 0, '.', ' ') . ' ' . $application->resume->currency : null])->filter()->join(' · ') }}
                                            </p>
                                            @if ($application->resume->has_file)
                                                <a href="{{ route('resumes.file.download', $application->resume) }}"
                                                   class="mt-2 inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                                                    {{ __('resumes.file_download') }}
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                <div class="flex w-full flex-col gap-2 sm:w-auto sm:shrink-0 sm:items-end">
                                    <form method="POST" action="{{ route('employer.applications.status', $application) }}"
                                          class="flex w-full items-center gap-2 sm:w-auto">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="min-h-11 w-full min-w-0 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-base font-medium text-slate-700 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100 sm:w-auto sm:text-sm">
                                            @foreach (\App\Enums\ApplicationStatus::cases() as $status)
                                                <option value="{{ $status->value }}" @selected($application->status === $status)>
                                                    {{ __('enums.application_statuses.' . $status->value) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <noscript>
                                            <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white">{{ __('messages.save') }}</button>
                                        </noscript>
                                    </form>

                                    @php($conversation = ($conversations ?? collect())->get($application->id))
                                    <a href="{{ route('conversations.start', $application) }}"
                                       class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-blue-300 hover:text-blue-700 sm:w-auto">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-7l-4 3v-3H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
                                        </svg>
                                        {{ __('chat.open') }}
                                        @if (($conversation->unread_count ?? 0) > 0)
                                            <span class="rounded-full bg-blue-600 px-2 py-0.5 text-[11px] font-bold text-white">
                                                {{ $conversation->unread_count > 9 ? '9+' : $conversation->unread_count }}
                                            </span>
                                        @endif
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
