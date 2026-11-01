@props(['href', 'label' => null, 'value'])

<a href="{{ $href }}"
   aria-label="{{ __('vacancies.remove_filter') }}: {{ $value }}"
   class="inline-flex max-w-full items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 shadow-sm transition hover:border-blue-300 hover:text-blue-700">
    @if ($label)
        <span class="shrink-0 text-slate-400">{{ $label }}:</span>
    @endif
    <span class="truncate">{{ $value }}</span>
    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18"/>
    </svg>
</a>
