@foreach (['experiences', 'educations'] as $section)
    @if ($resume->{$section}->isNotEmpty())
        <div class="mt-4 space-y-3 text-sm">
            <h3 class="font-bold">{{ __('release.'.$section) }}</h3>
            @foreach ($resume->{$section} as $entry)
                <div class="border-l-2 border-blue-200 pl-3">
                    <p class="font-semibold">{{ $entry->company ?? $entry->institution }} — {{ $entry->position ?? $entry->degree }}</p>
                    <p class="text-slate-500">{{ $entry->start_date->format('m.Y') }} — {{ $entry->is_current ? __('release.is_current') : $entry->end_date?->format('m.Y') }}</p>
                    @if ($entry->field_of_study)<p>{{ $entry->field_of_study }}</p>@endif
                    <p class="whitespace-pre-line break-words">{{ $entry->description }}</p>
                </div>
            @endforeach
        </div>
    @endif
@endforeach
