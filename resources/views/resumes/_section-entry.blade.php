<fieldset data-resume-entry class="space-y-4 rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <legend class="px-2 font-semibold">{{ __('release.'.$section) }}</legend>
    <div class="grid gap-4 sm:grid-cols-2">
        @foreach ($section === 'experiences' ? ['company', 'position'] : ['institution', 'degree', 'field_of_study'] as $name)
            <label class="block text-sm font-medium">
                {{ __('release.'.$name) }}
                <input name="{{ $section }}[{{ $index }}][{{ $name }}]" value="{{ $entry[$name] ?? '' }}" maxlength="255"
                       @required(in_array($name, ['company', 'position', 'institution']))
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
            </label>
        @endforeach
        @foreach (['start_date', 'end_date'] as $name)
            <label class="block text-sm font-medium">
                {{ __('release.'.$name) }}
                <input type="date" name="{{ $section }}[{{ $index }}][{{ $name }}]" value="{{ $entry[$name] ?? '' }}" max="{{ now()->toDateString() }}"
                       @if ($name === 'start_date') required @endif
                       @if ($name === 'end_date') data-entry-end @disabled($entry['is_current'] ?? false) @endif
                       class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">
            </label>
        @endforeach
    </div>
    <input type="hidden" name="{{ $section }}[{{ $index }}][is_current]" value="0">
    <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" data-entry-current name="{{ $section }}[{{ $index }}][is_current]" value="1" @checked($entry['is_current'] ?? false)>
        {{ __('release.is_current') }}
    </label>
    <label class="block text-sm font-medium">
        {{ __('release.description') }}
        <textarea name="{{ $section }}[{{ $index }}][description]" rows="3" maxlength="10000" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2">{{ $entry['description'] ?? '' }}</textarea>
    </label>
    <button type="button" data-remove-entry class="text-sm font-semibold text-red-600">{{ __('release.remove') }}</button>
</fieldset>
