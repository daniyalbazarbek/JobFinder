@php
    $done = collect($items)->where('done', true)->count();
    $total = count($items);
@endphp

@if ($done < $total)
    <section class="mb-6 rounded-3xl border border-blue-100 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-blue-600">{{ __('onboarding.title') }}</p>
                <h2 class="mt-2 text-xl font-bold text-slate-950">{{ __('onboarding.progress', ['done' => $done, 'total' => $total]) }}</h2>
            </div>
            <div class="flex w-full items-center gap-3 sm:max-w-xs">
                <div class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100"
                     role="progressbar"
                     aria-valuemin="0"
                     aria-valuemax="{{ $total }}"
                     aria-valuenow="{{ $done }}"
                     aria-label="{{ __('onboarding.title') }}">
                    <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-cyan-400" style="width: {{ round($done / max(1, $total) * 100) }}%"></div>
                </div>
                <span class="text-xs font-bold text-slate-500">{{ $done }}/{{ $total }}</span>
            </div>
        </div>

        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            @foreach ($items as $item)
                <a href="{{ $item['url'] }}"
                   class="flex items-start gap-3 rounded-2xl border p-4 transition {{ $item['done'] ? 'border-emerald-100 bg-emerald-50/60' : 'border-slate-200 hover:border-blue-300 hover:bg-slate-50' }}">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $item['done'] ? 'bg-emerald-600 text-white' : 'border border-slate-300 text-transparent' }}">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-semibold {{ $item['done'] ? 'text-emerald-900' : 'text-slate-900' }}">{{ $item['label'] }}</span>
                        <span class="mt-0.5 block text-xs leading-5 text-slate-500">{{ $item['hint'] }}</span>
                    </span>
                    @unless ($item['done'])
                        <span class="mt-0.5 shrink-0 text-xs font-semibold text-blue-600">{{ __('onboarding.open') }}</span>
                    @endunless
                </a>
            @endforeach
        </div>
    </section>
@endif
