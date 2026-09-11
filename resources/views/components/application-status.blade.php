@props(['status'])

@php
    $classes = match ($status->value) {
        'pending' => 'bg-amber-50 text-amber-700',
        'reviewed' => 'bg-blue-50 text-blue-700',
        'accepted' => 'bg-emerald-50 text-emerald-700',
        'rejected' => 'bg-red-50 text-red-700',
        default => 'bg-slate-100 text-slate-600',
    };
@endphp

<span {{ $attributes->class(['inline-flex max-w-full w-fit whitespace-normal break-words rounded-full px-3 py-1 text-center text-xs font-semibold', $classes]) }}>
    {{ __('enums.application_statuses.' . $status->value) }}
</span>
