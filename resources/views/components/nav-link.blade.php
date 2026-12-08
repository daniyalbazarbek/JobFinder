@props(['href', 'active' => false])

<a href="{{ $href }}"
   @if ($active) aria-current="page" @endif
   {{ $attributes->class([
       'rounded-lg px-3 py-2 text-sm font-medium transition',
       'bg-blue-50 text-blue-700' => $active,
       'text-slate-600 hover:bg-slate-50 hover:text-slate-900' => ! $active,
   ]) }}>
    {{ $slot }}
</a>
