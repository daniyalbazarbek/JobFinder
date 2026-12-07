@props(['vacancy', 'size' => 'md'])

@if ($vacancy->company)
    <x-company-avatar :company="$vacancy->company" :size="$size" />
@else
    @php
        $sizeClasses = match ($size) {
            'sm' => 'h-11 w-11 rounded-xl text-base',
            'lg' => 'h-16 w-16 rounded-2xl text-2xl',
            default => 'h-12 w-12 rounded-xl text-lg sm:h-14 sm:w-14 sm:rounded-2xl',
        };
    @endphp
    <div {{ $attributes->class(['flex shrink-0 items-center justify-center bg-gradient-to-br from-cyan-600 to-blue-700 font-bold text-white shadow-lg', $sizeClasses]) }}>
        {{ mb_strtoupper(mb_substr($vacancy->displayCompanyName() ?: 'hh', 0, 1)) }}
    </div>
@endif
