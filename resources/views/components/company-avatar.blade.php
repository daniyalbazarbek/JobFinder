@props(['company', 'size' => 'md'])

@php
    $palette = [
        'from-blue-500 to-indigo-600 shadow-blue-500/20',
        'from-violet-500 to-purple-600 shadow-violet-500/20',
        'from-emerald-500 to-teal-600 shadow-emerald-500/20',
        'from-amber-400 to-orange-500 shadow-amber-500/20',
        'from-rose-500 to-pink-600 shadow-rose-500/20',
        'from-cyan-500 to-sky-600 shadow-cyan-500/20',
        'from-fuchsia-500 to-purple-600 shadow-fuchsia-500/20',
        'from-lime-500 to-green-600 shadow-lime-500/20',
        'from-orange-500 to-red-500 shadow-orange-500/20',
        'from-teal-500 to-cyan-600 shadow-teal-500/20',
    ];
    $sizeClasses = match ($size) {
        'sm' => 'h-11 w-11 rounded-xl text-base',
        'lg' => 'h-16 w-16 rounded-2xl text-2xl',
        default => 'h-12 w-12 rounded-xl text-lg sm:h-14 sm:w-14 sm:rounded-2xl',
    };
    $colorSeed = $company->id ?? abs(crc32($company->name));
    $colorClasses = $palette[$colorSeed % count($palette)];
@endphp

<div role="img"
     aria-label="{{ $company->name }}"
     {{ $attributes->class([
    'flex shrink-0 items-center justify-center bg-gradient-to-br font-bold text-white shadow-lg',
    $sizeClasses,
    $colorClasses,
]) }}>
    {{ mb_strtoupper(mb_substr($company->name, 0, 1)) }}
</div>
