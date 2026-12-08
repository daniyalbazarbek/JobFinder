@props(['vacancy', 'isFavorite' => false])

@auth('api')
    @if (auth('api')->user()->isApplicant())
        <form method="POST" action="{{ route('favorites.toggle', $vacancy) }}" {{ $attributes }}>
            @csrf
            <button type="submit"
                    aria-label="{{ $isFavorite ? __('favorites.remove') : __('favorites.save') }}"
                    aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
                    title="{{ $isFavorite ? __('favorites.remove') : __('favorites.save') }}"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border transition {{ $isFavorite ? 'border-blue-200 bg-blue-50 text-blue-600 hover:bg-blue-100' : 'border-slate-200 bg-white text-slate-400 hover:border-blue-300 hover:text-blue-600' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 4.5A1.5 1.5 0 0 1 7.5 3h9A1.5 1.5 0 0 1 18 4.5V21l-6-3.75L6 21V4.5Z"/>
                </svg>
            </button>
        </form>
    @endif
@endauth
