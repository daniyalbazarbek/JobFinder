@extends('layouts.app')

@section('title', __('students.title'))

@section('content')
    <div class="bg-slate-50">
        <section class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
                <a href="{{ route('employer.dashboard') }}" class="text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                    {{ __('students.back') }}
                </a>
                <p class="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('students.nav') }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">{{ __('students.heading') }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">{{ __('students.intro') }}</p>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10">
            <form method="GET" action="{{ route('students.index') }}"
                  class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-lg font-bold text-slate-950">{{ __('students.filters') }}</h2>
                    <a href="{{ route('students.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">{{ __('students.reset') }}</a>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="vacancy_id" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('students.vacancy') }}</label>
                        <select id="vacancy_id" name="vacancy_id"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="">{{ __('students.choose_vacancy') }}</option>
                            @foreach ($vacancies as $vacancy)
                                <option value="{{ $vacancy->id }}" @selected((string) ($filters['vacancy_id'] ?? '') === (string) $vacancy->id)>
                                    {{ $vacancy->title }} · {{ $vacancy->opportunity_type->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="student_university" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('students.university') }}</label>
                        <input id="student_university" name="university" type="text" value="{{ $filters['university'] ?? '' }}" maxlength="255"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="student_program" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('students.program') }}</label>
                        <input id="student_program" name="study_program" type="text" value="{{ $filters['study_program'] ?? '' }}" maxlength="255"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="student_year" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('students.year') }}</label>
                        <input id="student_year" name="study_year" type="number" min="1" max="6" value="{{ $filters['study_year'] ?? '' }}"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="student_city" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('students.city') }}</label>
                        <input id="student_city" name="city" type="text" value="{{ $filters['city'] ?? '' }}" maxlength="255"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label for="student_skill" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ __('students.skill') }}</label>
                        <input id="student_skill" name="skill" type="text" value="{{ $filters['skill'] ?? '' }}" maxlength="100"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-3">
                    <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        {{ __('students.apply_filters') }}
                    </button>
                </div>
            </form>

            @if ($vacancies->isEmpty())
                <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-900">
                    {{ __('students.no_vacancy_selected') }}
                    <a href="{{ route('employer.vacancies.create') }}" class="ml-1 font-semibold underline">{{ __('vacancies.publish_action') }}</a>
                </div>
            @elseif ($selectedVacancy === null)
                <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm text-blue-900">
                    {{ __('students.no_vacancy_selected') }}
                </div>
            @endif

            @if ($students->isEmpty())
                <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <h2 class="text-2xl font-bold text-slate-950">{{ __('students.no_results') }}</h2>
                    <p class="mx-auto mt-3 max-w-md leading-7 text-slate-500">{{ __('students.no_results_hint') }}</p>
                </div>
            @else
                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($students as $resume)
                        @php($match = $matches[$resume->id] ?? null)
                        @php($student = $resume->user)
                        <article class="flex min-w-0 flex-col rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-start gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-600 to-cyan-500 text-base font-bold text-white">
                                    {{ mb_strtoupper(mb_substr($student->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <h2 class="break-words font-bold text-slate-950">{{ $student->name }}</h2>
                                    <p class="mt-0.5 break-words text-xs text-slate-500">
                                        {{ collect([$resume->university, $resume->study_program, $resume->study_year ? __('students.year').' '.$resume->study_year : null])->filter()->join(' · ') ?: $resume->title }}
                                    </p>
                                    <span class="mt-2 inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">{{ __('students.open_to_offers') }}</span>
                                </div>
                            </div>

                            @if ($resume->skills)
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach (array_slice($resume->skills, 0, 8) as $skill)
                                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[11px] font-semibold text-blue-700">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($resume->academic_interests)
                                <p class="mt-3 break-words text-xs leading-5 text-slate-500">
                                    <span class="font-semibold text-slate-700">{{ __('students.interests') }}:</span>
                                    {{ implode(', ', $resume->academic_interests) }}
                                </p>
                            @endif

                            @if ($resume->availability)
                                <p class="mt-2 break-words text-xs leading-5 text-slate-500">
                                    <span class="font-semibold text-slate-700">{{ __('students.availability') }}:</span>
                                    {{ $resume->availability }}
                                </p>
                            @endif

                            @if ($match)
                                <div class="mt-4 rounded-2xl border border-emerald-100 bg-emerald-50/60 p-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-emerald-800">{{ __('students.match') }}</span>
                                        <span class="rounded-full bg-emerald-600 px-2.5 py-1 text-xs font-bold text-white">{{ $match->score }}%</span>
                                    </div>
                                    @if ($match->matchedSkills)
                                        <p class="mt-2 break-words text-xs leading-5 text-emerald-900">{{ implode(', ', $match->matchedSkills) }}</p>
                                    @endif
                                    @if (! empty($match->reasons))
                                        <div class="mt-2 flex flex-wrap gap-1">
                                            @foreach ($match->reasons as $reason)
                                                <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-semibold text-emerald-700">{{ __('recommendations.reasons.' . $reason) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @elseif ($selectedVacancy !== null)
                                <p class="mt-4 rounded-xl bg-slate-50 px-3 py-2 text-xs text-slate-500">{{ __('students.no_match') }}</p>
                            @endif

                            <div class="mt-auto pt-4">
                                @if ($selectedVacancy !== null)
                                    <details class="group">
                                        <summary class="flex cursor-pointer list-none items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 [&::-webkit-details-marker]:hidden">
                                            {{ __('students.invite') }}
                                        </summary>
                                        <form method="POST" action="{{ route('students.invite', $resume) }}" class="mt-3 space-y-2" data-submit-loading data-loading-text="{{ __('messages.sending') }}">
                                            @csrf
                                            <input type="hidden" name="vacancy_id" value="{{ $selectedVacancy->id }}">
                                            <label for="invite-message-{{ $resume->id }}" class="block text-xs font-semibold text-slate-700">{{ __('students.invite_message') }}</label>
                                            <textarea id="invite-message-{{ $resume->id }}" name="message" rows="2" maxlength="1000"
                                                      class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-900 focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>
                                            <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800">
                                                {{ __('students.invite_submit') }}
                                            </button>
                                        </form>
                                    </details>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($students->hasPages())
                    <div class="mt-8 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                        {{ $students->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection
