@foreach (['experiences', 'educations'] as $section)
    @php
        $entries = old($section, $resume ? $resume->{$section}->map(fn ($entry) => [
            ...$entry->toArray(),
            'start_date' => $entry->start_date?->format('Y-m-d'),
            'end_date' => $entry->end_date?->format('Y-m-d'),
        ])->all() : []);
    @endphp
    <section data-resume-section class="space-y-4 border-t border-slate-200 pt-8">
        <h2 class="text-xl font-bold">{{ __('release.'.$section) }}</h2>
        <input type="hidden" name="{{ $section }}_present" value="1">
        <div data-resume-entries class="space-y-4">
            @foreach ($entries as $index => $entry)
                @include('resumes._section-entry', compact('section', 'index', 'entry'))
            @endforeach
        </div>
        <template data-entry-template>
            @include('resumes._section-entry', ['section' => $section, 'index' => '__INDEX__', 'entry' => []])
        </template>
        <button type="button" data-add-entry class="rounded-xl border border-blue-200 px-4 py-2 text-sm font-semibold text-blue-600">{{ __('release.add') }}</button>
    </section>
@endforeach
