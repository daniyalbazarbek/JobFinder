@php
    $flashes = collect([
        'success' => session('success'),
        'error' => session('error'),
        'status' => session('status'),
    ])->filter(fn ($message) => filled($message));
@endphp

@if ($flashes->isNotEmpty())
    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6" data-flash-region>
        @foreach ($flashes as $type => $message)
            @php($isError = $type === 'error')
            <div data-flash
                 data-flash-type="{{ $type }}"
                 role="{{ $isError ? 'alert' : 'status' }}"
                 class="mb-2 flex items-start gap-3 rounded-2xl border px-4 py-3 text-sm shadow-sm {{ $isError ? 'border-red-200 bg-red-50 text-red-800' : ($type === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-blue-200 bg-blue-50 text-blue-800') }}">
                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $isError ? 'bg-red-100 text-red-700' : ($type === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700') }}">
                    @if ($isError)
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01M10.3 4.3 3.6 16a2 2 0 0 0 1.7 3h13.4a2 2 0 0 0 1.7-3L13.7 4.3a2 2 0 0 0-3.4 0Z"/>
                        </svg>
                    @elseif ($type === 'success')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                        </svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5"/>
                            <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                        </svg>
                    @endif
                </span>
                <p class="min-w-0 flex-1 self-center font-medium leading-6">{{ $message }}</p>
                <button type="button" data-flash-close
                        aria-label="{{ __('messages.close') }}"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-current opacity-60 transition hover:bg-black/5 hover:opacity-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-current">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>
        @endforeach
    </div>
@endif
